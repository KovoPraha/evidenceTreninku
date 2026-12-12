package cz.kovopraha.kis.widgets;

import android.app.job.JobInfo;
import android.app.job.JobParameters;
import android.app.job.JobScheduler;
import android.app.job.JobService;
import android.appwidget.AppWidgetManager;
import android.content.ComponentName;
import android.content.Context;

import org.json.JSONObject;

import java.util.HashMap;
import java.util.Map;
import java.util.concurrent.ConcurrentHashMap;

public final class WidgetRefreshJob extends JobService {
    private static final int PERIODIC = 14151;
    private static final int MANUAL = 14152;
    private final Map<JobParameters, Thread> jobs = new ConcurrentHashMap<>();

    static void schedule(Context context, boolean periodic) {
        JobScheduler scheduler = context.getSystemService(JobScheduler.class);
        if (scheduler == null) return;
        JobInfo.Builder job = new JobInfo.Builder(periodic ? PERIODIC : MANUAL, new ComponentName(context, WidgetRefreshJob.class))
                .setRequiredNetworkType(JobInfo.NETWORK_TYPE_ANY);
        if (periodic) job.setPeriodic(30 * 60 * 1000L).setPersisted(true);
        scheduler.schedule(job.build());
    }

    static void cancel(Context context) {
        JobScheduler scheduler = context.getSystemService(JobScheduler.class);
        if (scheduler != null) {
            scheduler.cancel(PERIODIC);
            scheduler.cancel(MANUAL);
        }
    }

    @Override public boolean onStartJob(JobParameters params) {
        Thread worker = new Thread(() -> {
            try {
                refresh();
            } finally {
                if (jobs.remove(params) != null) jobFinished(params, false);
            }
        }, "KIS-widget-refresh");
        jobs.put(params, worker);
        worker.start();
        return true;
    }

    @Override public boolean onStopJob(JobParameters params) {
        Thread worker = jobs.remove(params);
        if (worker != null) worker.interrupt();
        return false;
    }

    private void refresh() {
        WidgetStore store = new WidgetStore(this);
        Map<WidgetStore.Settings, JSONObject> snapshots = new HashMap<>();
        Map<WidgetStore.Settings, Boolean> loaded = new HashMap<>();
        for (int id : AppWidgetManager.getInstance(this).getAppWidgetIds(KisWidget.component(this))) {
            if (Thread.currentThread().isInterrupted()) return;
            WidgetStore.Settings settings = store.settings(id);
            String credential = store.credential(settings);
            if (!snapshots.containsKey(settings)) {
                JSONObject snapshot = null;
                if (!credential.isEmpty()) {
                    try {
                        snapshot = KisApi.dashboard(credential, settings);
                        store.cache(settings, snapshot, credential);
                        loaded.put(settings, true);
                    } catch (KisApi.Error error) {
                        if (error.status == 401) {
                            store.expire(credential);
                        } else if (error.status == 403) {
                            store.clearSnapshot(settings);
                        } else {
                            snapshot = store.cache(settings);
                        }
                    } catch (Exception exception) {
                        snapshot = store.cache(settings);
                    }
                }
                snapshots.put(settings, snapshot);
            }
            if (!credential.equals(store.credential(settings))) {
                KisWidget.render(this, id, null, store.credential(settings), false, "");
                continue;
            }
            KisWidget.render(this, id, snapshots.get(settings), credential, loaded.containsKey(settings), "");
        }
    }
}
