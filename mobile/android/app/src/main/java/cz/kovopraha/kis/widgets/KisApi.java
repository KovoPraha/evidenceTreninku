package cz.kovopraha.kis.widgets;

import android.net.Uri;
import org.json.JSONObject;

import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;

final class KisApi {
    static final String BASE = "https://kis.kovopraha.cz";
    static final String SETTINGS = BASE + "/booking/widgety.php";

    static final class Error extends Exception {
        final int status;

        Error(int status, String message) {
            super(message);
            this.status = status;
        }
    }

    static Uri webLink(String supplied) {
        Uri uri = Uri.parse(supplied);
        if (!"https".equals(uri.getScheme()) || !"kis.kovopraha.cz".equals(uri.getEncodedAuthority())
                || uri.getPath() == null || !uri.getPath().startsWith("/booking/")) {
            return Uri.parse(SETTINGS);
        }
        return uri;
    }

    static JSONObject request(String action, String credential, JSONObject data) throws Exception {
        HttpURLConnection connection = (HttpURLConnection) new URL(BASE + "/booking/widget_api.php?action=" + action).openConnection();
        connection.setInstanceFollowRedirects(false);
        connection.setUseCaches(false);
        connection.setConnectTimeout(2500);
        connection.setReadTimeout(3500);
        connection.setRequestProperty("Accept", "application/json");
        if (!credential.isEmpty()) connection.setRequestProperty("Authorization", "Bearer " + credential);
        try {
            if (data != null) {
                connection.setRequestMethod("POST");
                connection.setDoOutput(true);
                connection.setRequestProperty("Content-Type", "application/json");
                try (var stream = connection.getOutputStream()) {
                    stream.write(data.toString().getBytes(StandardCharsets.UTF_8));
                }
            }
            int status = connection.getResponseCode();
            boolean success = status >= 200 && status < 300;
            try (InputStream stream = success ? connection.getInputStream() : connection.getErrorStream()) {
                ByteArrayOutputStream body = new ByteArrayOutputStream();
                if (stream != null) {
                    byte[] buffer = new byte[4096];
                    for (int count; (count = stream.read(buffer)) != -1; ) {
                        if (body.size() + count > 32768) throw new Error(status, "Odpověď KIS je příliš velká.");
                        body.write(buffer, 0, count);
                    }
                }
                if (!success) {
                    String message = "KIS nyní neodpovídá.";
                    try {
                        message = new JSONObject(body.toString(StandardCharsets.UTF_8.name())).optString("error", message);
                    } catch (org.json.JSONException ignored) {
                        // A web server may return a generic HTML error page.
                    }
                    throw new Error(status, message);
                }
                return new JSONObject(body.toString(StandardCharsets.UTF_8.name()));
            }
        } finally {
            connection.disconnect();
        }
    }

    static JSONObject dashboard(String credential, WidgetStore.Settings settings) throws Exception {
        return request("dashboard&mode=" + settings.mode() + "&events=" + settings.events()
                + "&messages=" + settings.messages(), credential, null);
    }

    private KisApi() {
    }
}
