package cz.kovopraha.kis.widgets;

import android.app.Activity;
import android.appwidget.AppWidgetManager;
import android.content.Intent;
import android.graphics.Color;
import android.os.Bundle;
import android.view.View;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.ScrollView;
import android.widget.Spinner;
import android.widget.TextView;

import org.json.JSONObject;

import java.util.Arrays;
import java.util.Map;

public final class SetupActivity extends Activity {
    private static final String[] MODES = {"calendar", "messages", "overview"};
    private WidgetStore store;
    private LinearLayout content;
    private TextView notice;
    private int widget = AppWidgetManager.INVALID_APPWIDGET_ID;
    private boolean busy;

    @Override public void onCreate(Bundle saved) {
        super.onCreate(saved);
        store = new WidgetStore(this);
        int requested = getIntent().getIntExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, AppWidgetManager.INVALID_APPWIDGET_ID);
        AppWidgetManager manager = AppWidgetManager.getInstance(this);
        if (Arrays.stream(manager.getAppWidgetIds(KisWidget.component(this))).anyMatch(id -> id == requested)) widget = requested;
        if (AppWidgetManager.ACTION_APPWIDGET_CONFIGURE.equals(getIntent().getAction())) {
            setResult(RESULT_CANCELED);
            if (widget == AppWidgetManager.INVALID_APPWIDGET_ID) {
                finish();
                return;
            }
        }
        show("");
    }

    private void show(String status) {
        ScrollView scroll = new ScrollView(this);
        scroll.setBackgroundColor(Color.rgb(243, 247, 252));
        LinearLayout root = new LinearLayout(this);
        root.setOrientation(LinearLayout.VERTICAL);
        int margin = dp(20);
        root.setPadding(margin, margin, margin, margin);
        root.setOnApplyWindowInsetsListener((view, insets) -> {
            view.setPadding(margin, margin + insets.getSystemWindowInsetTop(), margin, margin + insets.getSystemWindowInsetBottom());
            return insets;
        });
        scroll.addView(root);
        setContentView(scroll);
        content = root;
        text("KIS Widget", 26);
        boolean paired = !store.connections().isEmpty();
        text(paired ? "Telefon je připojený k účtu KIS." : "Připojte účet, ze kterého chcete načítat termíny a zprávy.", 16);
        notice = text(status, 15);
        notice.setVisibility(status.isEmpty() ? View.GONE : View.VISIBLE);
        notice.setAccessibilityLiveRegion(View.ACCESSIBILITY_LIVE_REGION_POLITE);

        JSONObject pending = store.pending();
        if (pending == null) {
            button(paired ? "Připojit jiný profil" : "Připojit KIS", () -> runNetwork(() -> {
                JSONObject pair = KisApi.request("pair", "", new JSONObject().put("platform", "android"));
                store.pending(pair);
                return () -> {
                    show("");
                    open(pair.optString("approval_url"));
                };
            }));
        } else {
            text("Párovací kód " + pending.optString("code"), 22);
            text("Opište kód na stránce KIS a vraťte se sem. Párování dokončíte tlačítkem níže.", 15);
            button("Otevřít KIS s párovacím kódem", () -> open(pending.optString("approval_url")));
            button("Dokončit párování", () -> runNetwork(() -> {
                String credential = pending.getString("credential");
                JSONObject result = KisApi.request("status", credential, null);
                if (!result.optBoolean("paired")) return () -> show("Čeká se na schválení v prohlížeči.");
                store.connect(credential, result.getString("profile"));
                WidgetRefreshJob.schedule(this, true);
                WidgetRefreshJob.schedule(this, false);
                return () -> show("Zařízení připojeno.");
            }));
            button("Zrušit místní párování", () -> {
                store.clearPending();
                show("");
            });
        }

        if (widget != AppWidgetManager.INVALID_APPWIDGET_ID) {
            configure();
        } else if (paired) {
            button("Přidat widget na plochu", () -> {
                AppWidgetManager manager = AppWidgetManager.getInstance(this);
                if (!manager.isRequestPinAppWidgetSupported()
                        || !manager.requestPinAppWidget(KisWidget.component(this), null, null)) {
                    show("Otevřete nabídku widgetů na ploše a přidejte KIS Widget.");
                }
            });
        }
        button("Správa zařízení a aktualizace", () -> open(KisApi.SETTINGS));
    }

    private void configure() {
        WidgetStore.Settings selected = store.settings(widget);
        Map<String, String> profiles = store.connections();
        text("Profil pro tento widget", 16);
        String[] devices = profiles.keySet().toArray(new String[0]);
        Spinner profile = spinner(devices.length == 0 ? new String[] {"Nejdřív připojte profil"}
                : profiles.values().toArray(new String[0]));
        profile.setSelection(Math.max(0, Arrays.asList(devices).indexOf(selected.connection())));
        text("Režim widgetu", 16);
        Spinner mode = spinner(new String[] {"Kalendář", "Zprávy", "Přehled"});
        mode.setSelection(Math.max(0, Arrays.asList(MODES).indexOf(selected.mode())));
        text("Počet termínů", 16);
        Spinner events = spinner(new String[] {"1", "2", "3", "4", "5"});
        events.setSelection(selected.events() - 1);
        text("Počet zpráv", 16);
        Spinner messages = spinner(new String[] {"1", "2", "3", "4", "5"});
        messages.setSelection(selected.messages() - 1);
        button("Uložit widget", () -> {
            WidgetStore.Settings value = new WidgetStore.Settings(MODES[mode.getSelectedItemPosition()],
                    events.getSelectedItemPosition() + 1, messages.getSelectedItemPosition() + 1,
                    devices.length == 0 ? "" : devices[profile.getSelectedItemPosition()]);
            store.settings(widget, value);
            KisWidget.render(this, widget, store.cache(value), store.credential(value), false, "");
            WidgetRefreshJob.schedule(this, true);
            WidgetRefreshJob.schedule(this, false);
            setResult(RESULT_OK, new Intent().putExtra(AppWidgetManager.EXTRA_APPWIDGET_ID, widget));
            finish();
        });
    }

    private TextView text(String value, int size) {
        TextView view = new TextView(this);
        view.setText(value);
        view.setTextSize(size);
        view.setTextColor(Color.rgb(19, 38, 59));
        view.setPadding(0, dp(5), 0, dp(5));
        content.addView(view);
        return view;
    }

    private Spinner spinner(String[] values) {
        Spinner spinner = new Spinner(this);
        ArrayAdapter<String> adapter = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, values);
        adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinner.setAdapter(adapter);
        content.addView(spinner, new LinearLayout.LayoutParams(-1, dp(48)));
        return spinner;
    }

    private void button(String name, Runnable action) {
        Button button = new Button(this);
        button.setText(name);
        button.setAllCaps(false);
        button.setMinHeight(dp(48));
        button.setOnClickListener(view -> {
            if (!busy) action.run();
        });
        content.addView(button);
    }

    private void open(String url) {
        startActivity(new Intent(Intent.ACTION_VIEW, KisApi.webLink(url)));
    }

    private int dp(int value) {
        return Math.round(value * getResources().getDisplayMetrics().density);
    }

    private interface Operation {
        Runnable run() throws Exception;
    }

    private void runNetwork(Operation operation) {
        if (busy) return;
        busy = true;
        notice.setText("Ověřuji připojení…");
        notice.setVisibility(View.VISIBLE);
        new Thread(() -> {
            Runnable done;
            try {
                done = operation.run();
            } catch (KisApi.Error error) {
                if (error.status == 401) store.clearPending();
                done = () -> show(error.getMessage());
            } catch (Exception exception) {
                done = () -> show("KIS nyní neodpovídá. Zkontrolujte připojení a zkuste to znovu.");
            }
            Runnable callback = done;
            runOnUiThread(() -> {
                busy = false;
                if (!isDestroyed() && !isFinishing()) callback.run();
            });
        }, "KIS-widget-setup").start();
    }
}
