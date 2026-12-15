package cz.kovopraha.kis.widgets;

import android.app.PendingIntent;
import android.appwidget.AppWidgetManager;
import android.appwidget.AppWidgetProvider;
import android.content.ComponentName;
import android.content.Context;
import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.View;
import android.widget.RemoteViews;

import org.json.JSONArray;
import org.json.JSONObject;

import java.time.LocalDate;
import java.time.format.DateTimeFormatter;
import java.util.List;
import java.util.concurrent.atomic.AtomicBoolean;

public final class KisWidget extends AppWidgetProvider {
    private static final String RSVP = "cz.kovopraha.kis.widgets.RSVP";
    private static final AtomicBoolean WRITING = new AtomicBoolean();

    static ComponentName component(Context context) {
        return new ComponentName(context, KisWidget.class);
    }

    @Override public void onEnabled(Context context) {
        WidgetRefreshJob.schedule(context, true);
    }

    @Override public void onDisabled(Context context) {
        WidgetRefreshJob.cancel(context);
    }

    @Override public void onDeleted(Context context, int[] ids) {
        WidgetStore store = new WidgetStore(context);
        for (int id : ids) store.deleteWidget(id);
    }

    @Override public void onUpdate(Context context, AppWidgetManager manager, int[] ids) {
        WidgetStore store = new WidgetStore(context);
        for (int id : ids) {
            WidgetStore.Settings settings = store.settings(id);
            render(context, id, store.cache(settings), store.credential(settings), false, "");
        }
        WidgetRefreshJob.schedule(context, false);
    }

    @Override public void onAppWidgetOptionsChanged(Context context, AppWidgetManager manager, int id, Bundle options) {
        onUpdate(context, manager, new int[] {id});
    }

    @Override public void onReceive(Context context, Intent intent) {
        if (!RSVP.equals(intent.getAction())) {
            super.onReceive(context, intent);
            return;
        }
        Uri destination = intent.getData();
        List<String> parts = destination == null ? java.util.Collections.emptyList() : destination.getPathSegments();
        if (parts.size() != 5 || !parts.get(0).matches("[1-9][0-9]{0,8}")
                || !parts.get(1).matches("[1-9][0-9]{0,8}") || !parts.get(3).matches("[a-f0-9]{64}")) return;
        int widget = Integer.parseInt(parts.get(0));
        int event = Integer.parseInt(parts.get(1));
        String state = parts.get(2);
        if (!"going".equals(state) && !"not_going".equals(state) && !"maybe".equals(state)) return;
        AppWidgetManager manager = AppWidgetManager.getInstance(context);
        if (!java.util.Arrays.stream(manager.getAppWidgetIds(component(context))).anyMatch(id -> id == widget)) return;
        WidgetStore store = new WidgetStore(context);
        WidgetStore.Settings settings = store.settings(widget);
        String credential = store.credential(settings);
        if (!credential.startsWith(parts.get(4) + ".") || !WRITING.compareAndSet(false, true)) return;

        PendingResult result = goAsync();
        Context app = context.getApplicationContext();
        new Thread(() -> {
            JSONObject data = store.cache(settings);
            String feedback = "Zápis se nepodařilo ověřit";
            boolean refresh = false;
            try {
                if (!credential.equals(store.credential(settings))) return;
                JSONObject payload = new JSONObject().put("id", event).put("response", state).put("revision", parts.get(3));
                JSONObject reply = KisApi.request("rsvp", credential, payload);
                feedback = "Účast uložena";
                refresh = true;
                if (data != null) {
                    JSONArray entries = data.optJSONArray("events");
                    for (int index = 0; entries != null && index < entries.length(); index++) {
                        JSONObject row = entries.optJSONObject(index);
                        if (row != null && row.optInt("id") == event && "training".equals(row.optString("type"))) {
                            row.put("status", reply.getString("status"));
                            row.put("actions", new JSONArray());
                        }
                    }
                    store.cache(settings, data, credential);
                }
            } catch (KisApi.Error error) {
                if (error.status == 401) {
                    store.expire(credential);
                    data = null;
                } else if (error.status == 403) {
                    store.clearSnapshot(settings);
                    data = null;
                }
                if (error.status == 409) feedback = error.getMessage();
                refresh = true;
            } catch (Exception ignored) {
                // A failed or timed out write is never queued for a later replay.
            } finally {
                WidgetStore.Settings current = store.settings(widget);
                if (settings.equals(current) && credential.equals(store.credential(current))) {
                    render(app, widget, data, credential, false, feedback);
                } else {
                    render(app, widget, null, store.credential(current), false, "");
                }
                if (refresh) WidgetRefreshJob.schedule(app, false);
                WRITING.set(false);
                result.finish();
            }
        }, "KIS-RSVP").start();
    }

    private static PendingIntent setup(Context context, int widget) {
        Intent intent = new Intent(context, SetupActivity.class)
                .setData(Uri.parse("kis-widget://setup/" + widget))
                .putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, widget);
        return PendingIntent.getActivity(context, 0, intent, PendingIntent.FLAG_IMMUTABLE | PendingIntent.FLAG_UPDATE_CURRENT);
    }

    private static PendingIntent open(Context context, String url) {
        Intent intent = new Intent(Intent.ACTION_VIEW, KisApi.webLink(url));
        return PendingIntent.getActivity(context, 0, intent, PendingIntent.FLAG_IMMUTABLE);
    }

    private static PendingIntent response(Context context, int widget, JSONObject event, String state, String credential) {
        String device = credential.split("\\.", 2)[0];
        String path = widget + "/" + event.optInt("id") + "/" + state + "/" + event.optString("revision") + "/" + device;
        Intent intent = new Intent(context, KisWidget.class).setAction(RSVP).setData(Uri.parse("kis-widget://rsvp/" + path));
        return PendingIntent.getBroadcast(context, 0, intent, PendingIntent.FLAG_IMMUTABLE);
    }

    static void render(Context context, int widget, JSONObject data, String credential, boolean fresh, String feedback) {
        AppWidgetManager manager = AppWidgetManager.getInstance(context);
        WidgetStore store = new WidgetStore(context);
        WidgetStore.Settings settings = store.settings(widget);
        Bundle size = manager.getAppWidgetOptions(widget);
        int width = size.getInt(AppWidgetManager.OPTION_APPWIDGET_MIN_WIDTH);
        int height = size.getInt(AppWidgetManager.OPTION_APPWIDGET_MIN_HEIGHT);
        boolean small = width < 220 || height < 128;
        boolean large = height >= 240;
        RemoteViews layout = new RemoteViews(context.getPackageName(), R.layout.kis_widget);
        layout.setTextViewText(R.id.title, switch (settings.mode()) {
            case "messages" -> "Zprávy KIS";
            case "overview" -> "Přehled KIS";
            default -> "Kalendář KIS";
        });
        layout.removeAllViews(R.id.items);
        layout.setOnClickPendingIntent(R.id.title, setup(context, widget));
        layout.setTextViewText(R.id.profile, data == null || "messages".equals(settings.mode()) ? "" : data.optString("profile"));
        layout.setViewVisibility(R.id.profile, data == null || "messages".equals(settings.mode()) ? View.GONE : View.VISIBLE);
        if (data == null) {
            layout.setTextViewText(R.id.feedback, credential.isEmpty() ? "Klepnutím připojte KIS" : "Data zatím nejsou dostupná");
            layout.setOnClickPendingIntent(R.id.feedback, setup(context, widget));
            manager.updateAppWidget(widget, layout);
            return;
        }

        boolean overview = "overview".equals(settings.mode());
        int eventLimit = small ? 1 : (large ? (overview ? 3 : 5) : (overview ? 1 : 2));
        int messageLimit = small ? 1 : (large ? (overview ? 2 : 5) : (overview ? 1 : 3));
        JSONArray events = data.optJSONArray("events");
        JSONArray messages = data.optJSONArray("messages");
        int count = 0;
        for (int index = 0; events != null && index < Math.min(eventLimit, events.length()); index++) {
            JSONObject event = events.optJSONObject(index);
            if (event == null) continue;
            boolean training = "training".equals(event.optString("type"));
            String state = event.optString("status");
            RemoteViews item = item(context, event.optString("title"), clubDate(event.optString("starts_at"), true)
                    + " · " + (training ? "Trénink" : "Závod") + " · " + stateLabel(state, training)
                    + (event.optString("place").isEmpty() ? "" : " · " + event.optString("place")), event.optString("url"));
            JSONArray actions = event.optJSONArray("actions");
            if (index == 0 && !small && fresh && training && actions != null && actions.length() > 0) {
                item.setViewVisibility(R.id.actions, View.VISIBLE);
                item.setTextViewText(R.id.going, "going".equals(state) ? "Budu ✓" : "Budu");
                item.setTextViewText(R.id.not_going, "not_going".equals(state) ? "Nebudu ✓" : "Nebudu");
                item.setOnClickPendingIntent(R.id.going, response(context, widget, event, "going", credential));
                item.setOnClickPendingIntent(R.id.not_going, response(context, widget, event, "not_going", credential));
                item.setTextViewText(R.id.maybe, "maybe".equals(state) ? "Nevím ✓" : "Nevím");
                item.setOnClickPendingIntent(R.id.maybe, response(context, widget, event, "maybe", credential));
            }
            layout.addView(R.id.items, item);
            count++;
        }
        if (small && overview && count > 0) messageLimit = 0;
        for (int index = 0; messages != null && index < Math.min(messageLimit, messages.length()); index++) {
            JSONObject message = messages.optJSONObject(index);
            if (message == null) continue;
            String detail = clubDate(message.optString("date"), false);
            if (large && "messages".equals(settings.mode()) && index == 0 && !message.optString("preview").isEmpty()) {
                detail += " · " + message.optString("preview");
            }
            layout.addView(R.id.items, item(context, (message.optBoolean("unread", false) ? "● " : "") + message.optString("title"), detail, message.optString("url")));
            count++;
        }
        String finalFeedback = feedback;
        if (finalFeedback.isEmpty() && count == 0) finalFeedback = "V tomto přehledu zatím nic není";
        if (finalFeedback.isEmpty() && !fresh) finalFeedback = "Načteno " + clubDate(data.optString("generated_at"), true);
        layout.setTextViewText(R.id.feedback, finalFeedback);
        layout.setOnClickPendingIntent(R.id.feedback, open(context, data.optString(
                "messages".equals(settings.mode()) ? "messages_url" : "calendar_url")));
        manager.updateAppWidget(widget, layout);
    }

    private static RemoteViews item(Context context, String title, String detail, String url) {
        RemoteViews item = new RemoteViews(context.getPackageName(), R.layout.kis_widget_item);
        item.setTextViewText(R.id.item_title, title);
        item.setTextViewText(R.id.item_detail, detail);
        item.setOnClickPendingIntent(R.id.item_title, open(context, url));
        item.setOnClickPendingIntent(R.id.item_detail, open(context, url));
        return item;
    }

    private static String stateLabel(String state, boolean training) {
        return switch (state) {
            case "going" -> "Budu";
            case "not_going" -> "Nebudu";
            case "maybe" -> "Nevím";
            case "confirmed" -> "Přihlášeno";
            case "waitlisted" -> "Čeká na místo";
            case "payment_pending" -> "Čeká na úhradu";
            default -> training ? "Bez odpovědi" : "Detail závodu";
        };
    }

    private static String clubDate(String text, boolean time) {
        if (text.length() < 10) return "";
        try {
            String date = LocalDate.parse(text.substring(0, 10)).format(DateTimeFormatter.ofPattern("d. M."));
            return time && text.length() >= 16 ? date + " " + text.substring(11, 16) : date;
        } catch (java.time.DateTimeException exception) {
            return "";
        }
    }
}
