package cz.kovopraha.kis.widgets;

import android.content.Context;
import android.content.SharedPreferences;
import android.security.keystore.KeyGenParameterSpec;
import android.security.keystore.KeyProperties;
import android.util.Base64;

import org.json.JSONObject;

import java.nio.charset.StandardCharsets;
import java.security.KeyStore;
import java.time.OffsetDateTime;
import java.util.LinkedHashMap;
import java.util.Map;
import javax.crypto.Cipher;
import javax.crypto.KeyGenerator;
import javax.crypto.SecretKey;
import javax.crypto.spec.GCMParameterSpec;

final class WidgetStore {
    private static final String ALIAS = "kis.widget.storage.v1";
    private static final Object LOCK = new Object();
    private final SharedPreferences preferences;

    record Settings(String mode, int events, int messages, String connection) {
        String cacheKey() {
            return "cache." + connection + "." + mode + ":" + events + ":" + messages;
        }
    }

    WidgetStore(Context context) {
        preferences = context.getApplicationContext().getSharedPreferences("widget", Context.MODE_PRIVATE);
    }

    static SecretKey storageKey() throws Exception {
        KeyStore keyStore = KeyStore.getInstance("AndroidKeyStore");
        keyStore.load(null);
        var existing = keyStore.getKey(ALIAS, null);
        if (existing instanceof SecretKey) return (SecretKey) existing;
        KeyGenerator generator = KeyGenerator.getInstance(KeyProperties.KEY_ALGORITHM_AES, "AndroidKeyStore");
        generator.init(new KeyGenParameterSpec.Builder(ALIAS, KeyProperties.PURPOSE_ENCRYPT | KeyProperties.PURPOSE_DECRYPT)
                .setBlockModes(KeyProperties.BLOCK_MODE_GCM).setEncryptionPaddings(KeyProperties.ENCRYPTION_PADDING_NONE).build());
        return generator.generateKey();
    }

    private String secret(String name) {
        synchronized (LOCK) {
            String encoded = preferences.getString(name, "");
            if (encoded == null || encoded.isEmpty()) return "";
            try {
                String[] parts = encoded.split(":", 2);
                Cipher cipher = Cipher.getInstance("AES/GCM/NoPadding");
                cipher.init(Cipher.DECRYPT_MODE, storageKey(), new GCMParameterSpec(128, Base64.decode(parts[0], Base64.NO_WRAP)));
                cipher.updateAAD(name.getBytes(StandardCharsets.UTF_8));
                return new String(cipher.doFinal(Base64.decode(parts[1], Base64.NO_WRAP)), StandardCharsets.UTF_8);
            } catch (Exception exception) {
                preferences.edit().remove(name).apply();
                return "";
            }
        }
    }

    private void saveSecret(String name, String content) throws Exception {
        synchronized (LOCK) {
            Cipher cipher = Cipher.getInstance("AES/GCM/NoPadding");
            cipher.init(Cipher.ENCRYPT_MODE, storageKey());
            cipher.updateAAD(name.getBytes(StandardCharsets.UTF_8));
            String iv = Base64.encodeToString(cipher.getIV(), Base64.NO_WRAP);
            String data = Base64.encodeToString(cipher.doFinal(content.getBytes(StandardCharsets.UTF_8)), Base64.NO_WRAP);
            if (!preferences.edit().putString(name, iv + ":" + data).commit()) {
                throw new IllegalStateException("Data widgetu se nepodařilo uložit.");
            }
        }
    }

    String credential(Settings settings) {
        return secret("credential." + settings.connection());
    }

    Map<String, String> connections() {
        Map<String, String> profiles = new LinkedHashMap<>();
        for (String name : preferences.getAll().keySet()) {
            if (name.startsWith("profile.")) {
                String label = secret(name);
                if (!label.isEmpty()) profiles.put(name.substring("profile.".length()), label);
            }
        }
        return profiles;
    }

    void connect(String credential, String profile) throws Exception {
        synchronized (LOCK) {
            String id = credential.substring(0, credential.indexOf('.'));
            saveSecret("credential." + id, credential);
            saveSecret("profile." + id, profile);
            SharedPreferences.Editor editor = preferences.edit().remove("pending");
            if (!preferences.contains("default")) editor.putString("default", id);
            editor.apply();
        }
    }

    void expire(String credential) {
        if (credential.isEmpty()) return;
        synchronized (LOCK) {
            String id = credential.substring(0, credential.indexOf('.'));
            SharedPreferences.Editor editor = preferences.edit().remove("credential." + id).remove("profile." + id);
            for (String name : preferences.getAll().keySet()) {
                if (name.startsWith("cache." + id + ".")) editor.remove(name);
            }
            editor.apply();
        }
    }

    JSONObject pending() {
        try {
            JSONObject data = new JSONObject(secret("pending"));
            if (data.getLong("expires_at") * 1000 > System.currentTimeMillis()) return data;
        } catch (Exception ignored) {
            // No current pairing request.
        }
        clearPending();
        return null;
    }

    void pending(JSONObject value) throws Exception {
        saveSecret("pending", value.toString());
    }

    void clearPending() {
        preferences.edit().remove("pending").apply();
    }

    Settings settings(int widget) {
        String connection = preferences.getString("connection." + widget, "");
        if (connection.isEmpty()) connection = preferences.getString("default", "");
        return new Settings(preferences.getString("mode." + widget, "calendar"),
                preferences.getInt("events." + widget, 5), preferences.getInt("messages." + widget, 3), connection);
    }

    void clearSnapshot(Settings settings) {
        preferences.edit().remove(settings.cacheKey()).apply();
    }

    void settings(int widget, Settings settings) {
        preferences.edit().putString("mode." + widget, settings.mode()).putInt("events." + widget, settings.events())
                .putInt("messages." + widget, settings.messages()).putString("connection." + widget, settings.connection()).apply();
    }

    void deleteWidget(int widget) {
        preferences.edit().remove("mode." + widget).remove("events." + widget).remove("messages." + widget).remove("connection." + widget).apply();
    }

    void cache(Settings settings, JSONObject data, String credential) throws Exception {
        synchronized (LOCK) {
            if (credential.equals(credential(settings))) saveSecret(settings.cacheKey(), data.toString());
        }
    }

    JSONObject cache(Settings settings) {
        try {
            JSONObject data = new JSONObject(secret(settings.cacheKey()));
            long age = System.currentTimeMillis() - OffsetDateTime.parse(data.getString("generated_at")).toInstant().toEpochMilli();
            return age >= 0 && age < 6 * 3600000L ? data : null;
        } catch (Exception exception) {
            return null;
        }
    }

}
