#!/bin/bash
# Web2App AI Lite — APK Build Worker
# Called by PHP: bash build-apk.sh <app_id> <build_dir> <config_json>
# Requires: javac, dx, aapt2, zipalign, apksigner

set -euo pipefail

APP_ID="$1"
BUILD_DIR="$2"
CONFIG_JSON="$3"

# ── Tool paths (adjust for your server) ──────────────────────────────────────
JAVA=$(command -v java || echo "")
JAVAC=$(command -v javac || echo "")
AAPT2=$(command -v aapt2 || echo "")
ZIPALIGN=$(command -v zipalign || echo "")
APKSIGNER=$(command -v apksigner || echo "")
DX=$(find /usr/lib/android-sdk/build-tools -name "dx" -type f 2>/dev/null | head -1)

# SDK paths (relative to script location)
SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
ANDROID_JAR="$SCRIPT_DIR/sdk/android.jar"
KEYSTORE="$SCRIPT_DIR/keystore/app.keystore"
KEYSTORE_PASS="web2app123"
KEY_ALIAS="web2app"

LOG_FILE="$BUILD_DIR/build.log"
APK_OUT="$BUILD_DIR/output.apk"
STATUS_FILE="$BUILD_DIR/status"

echo "building" > "$STATUS_FILE"

log() { echo "[$(date '+%H:%M:%S')] $*" | tee -a "$LOG_FILE"; }

fail() {
  log "ERROR: $*"
  echo "failed:$*" > "$STATUS_FILE"
  exit 1
}

# ── Validate tools ────────────────────────────────────────────────────────────
log "=== Web2App Build Start (app_id=$APP_ID) ==="
[ -z "$JAVAC" ] && fail "javac not found. Install OpenJDK: apt-get install openjdk-17-jdk"
[ -z "$AAPT2" ] && fail "aapt2 not found. Install android-sdk-build-tools"
[ -z "$ZIPALIGN" ] && fail "zipalign not found"
[ -z "$APKSIGNER" ] && fail "apksigner not found"
[ -z "$DX" ] && fail "dx not found. Install dalvik-exchange"
[ ! -f "$ANDROID_JAR" ] && fail "android.jar missing at $ANDROID_JAR"
[ ! -f "$KEYSTORE" ] && fail "keystore missing at $KEYSTORE"

log "javac:     $JAVAC"
log "aapt2:     $AAPT2"
log "dx:        $DX"
log "apksigner: $APKSIGNER"

# ── Parse config ──────────────────────────────────────────────────────────────
APP_NAME=$(echo "$CONFIG_JSON" | python3 -c "import sys,json; d=json.load(sys.stdin); print(d['app_name'])")
PKG_NAME=$(echo "$CONFIG_JSON" | python3 -c "import sys,json; d=json.load(sys.stdin); print(d['package_name'])")
URL=$(echo "$CONFIG_JSON"      | python3 -c "import sys,json; d=json.load(sys.stdin); print(d['website_url'])")
COLOR=$(echo "$CONFIG_JSON"    | python3 -c "import sys,json; d=json.load(sys.stdin); print(d['primary_color'])")
VERSION_CODE=$(echo "$CONFIG_JSON" | python3 -c "import sys,json; d=json.load(sys.stdin); print(d.get('version_code',1))")
VERSION_NAME=$(echo "$CONFIG_JSON" | python3 -c "import sys,json; d=json.load(sys.stdin); print(d.get('version_name','1.0'))")

log "App:     $APP_NAME ($PKG_NAME)"
log "URL:     $URL"
log "Color:   $COLOR"

PKG_PATH=$(echo "$PKG_NAME" | tr '.' '/')
PARTS=(${PKG_NAME//./ })
CLASS_NAME="${PARTS[-1]^}MainActivity"

# ── Create project structure ──────────────────────────────────────────────────
SRC="$BUILD_DIR/src"
RES="$BUILD_DIR/res"
ASSETS="$BUILD_DIR/assets"
BIN="$BUILD_DIR/bin"

mkdir -p "$SRC/$PKG_PATH"
mkdir -p "$RES/values" "$RES/drawable" "$RES/layout" "$RES/mipmap-hdpi" "$RES/mipmap-xhdpi" "$RES/mipmap-xxhdpi" "$RES/mipmap-xxxhdpi"
mkdir -p "$ASSETS"
mkdir -p "$BIN/compiled_res" "$BIN/gen" "$BIN/classes"

# ── Write Java source ─────────────────────────────────────────────────────────
log "Writing Java source..."
cat > "$SRC/$PKG_PATH/$CLASS_NAME.java" << JAVA
package $PKG_NAME;
import android.app.Activity;
import android.graphics.Color;
import android.os.Bundle;
import android.view.KeyEvent;
import android.view.View;
import android.view.Window;
import android.webkit.WebChromeClient;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.FrameLayout;
import android.widget.ProgressBar;
public class $CLASS_NAME extends Activity {
    private WebView webView;
    private ProgressBar progressBar;
    private static final String APP_URL = "$URL";
    @Override protected void onCreate(Bundle s) {
        super.onCreate(s);
        requestWindowFeature(Window.FEATURE_NO_TITLE);
        FrameLayout frame = new FrameLayout(this);
        webView = new WebView(this);
        progressBar = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progressBar.setMax(100);
        progressBar.setProgressTintList(android.content.res.ColorStateList.valueOf(Color.parseColor("$COLOR")));
        FrameLayout.LayoutParams pbParams = new FrameLayout.LayoutParams(
            FrameLayout.LayoutParams.MATCH_PARENT, 8);
        pbParams.gravity = android.view.Gravity.TOP;
        frame.addView(webView, new FrameLayout.LayoutParams(
            FrameLayout.LayoutParams.MATCH_PARENT, FrameLayout.LayoutParams.MATCH_PARENT));
        frame.addView(progressBar, pbParams);
        setContentView(frame);
        WebSettings ws = webView.getSettings();
        ws.setJavaScriptEnabled(true);
        ws.setDomStorageEnabled(true);
        ws.setLoadWithOverviewMode(true);
        ws.setUseWideViewPort(true);
        ws.setBuiltInZoomControls(false);
        webView.setWebChromeClient(new WebChromeClient() {
            @Override public void onProgressChanged(WebView v, int p) {
                progressBar.setProgress(p);
                progressBar.setVisibility(p < 100 ? View.VISIBLE : View.GONE);
            }
        });
        webView.setWebViewClient(new WebViewClient() {
            @Override public boolean shouldOverrideUrlLoading(WebView v, String u) {
                if(u.startsWith("http://") || u.startsWith("https://")) { v.loadUrl(u); return true; }
                try { startActivity(new android.content.Intent(android.content.Intent.ACTION_VIEW, android.net.Uri.parse(u))); } catch(Exception e){}
                return true;
            }
        });
        webView.loadUrl(APP_URL);
    }
    @Override public boolean onKeyDown(int k, android.view.KeyEvent e) {
        if(k == KeyEvent.KEYCODE_BACK && webView.canGoBack()) { webView.goBack(); return true; }
        return super.onKeyDown(k, e);
    }
    @Override protected void onResume() { super.onResume(); webView.onResume(); }
    @Override protected void onPause() { super.onPause(); webView.onPause(); }
}
JAVA

# ── Write resources ───────────────────────────────────────────────────────────
log "Writing resources..."
APP_ESCAPED=$(printf '%s' "$APP_NAME" | sed 's/&/\&amp;/g; s/</\&lt;/g; s/>/\&gt;/g; s/"/\&quot;/g; s/'"'"'/\&apos;/g')
cat > "$RES/values/strings.xml" << XML
<?xml version="1.0" encoding="utf-8"?>
<resources><string name="app_name">$APP_ESCAPED</string></resources>
XML

cat > "$RES/values/colors.xml" << XML
<?xml version="1.0" encoding="utf-8"?>
<resources>
    <color name="colorPrimary">$COLOR</color>
    <color name="colorPrimaryDark">$COLOR</color>
</resources>
XML

cat > "$RES/values/styles.xml" << XML
<?xml version="1.0" encoding="utf-8"?>
<resources>
    <style name="AppTheme" parent="android:Theme.Material.Light.NoActionBar">
        <item name="android:windowBackground">@color/colorPrimary</item>
    </style>
</resources>
XML

# ── Write AndroidManifest ─────────────────────────────────────────────────────
cat > "$BUILD_DIR/AndroidManifest.xml" << XML
<?xml version="1.0" encoding="utf-8"?>
<manifest xmlns:android="http://schemas.android.com/apk/res/android" package="$PKG_NAME">
    <uses-permission android:name="android.permission.INTERNET"/>
    <uses-permission android:name="android.permission.ACCESS_NETWORK_STATE"/>
    <application android:label="@string/app_name" android:allowBackup="false"
        android:theme="@style/AppTheme" android:usesCleartextTraffic="true"
        android:icon="@mipmap/ic_launcher">
        <activity android:name=".$CLASS_NAME" android:exported="true"
            android:configChanges="orientation|screenSize"
            android:windowSoftInputMode="adjustResize">
            <intent-filter>
                <action android:name="android.intent.action.MAIN"/>
                <category android:name="android.intent.category.LAUNCHER"/>
            </intent-filter>
        </activity>
    </application>
</manifest>
XML

# ── Copy icon if provided, else create placeholder ────────────────────────────
ICON_SRC="$BUILD_DIR/icon_input"
if [ -f "$ICON_SRC" ]; then
    log "Using custom icon..."
    cp "$ICON_SRC" "$RES/mipmap-hdpi/ic_launcher.png"
    cp "$ICON_SRC" "$RES/mipmap-xhdpi/ic_launcher.png"
    cp "$ICON_SRC" "$RES/mipmap-xxhdpi/ic_launcher.png"
    cp "$ICON_SRC" "$RES/mipmap-xxxhdpi/ic_launcher.png"
else
    # Create a simple colored PNG icon using Python
    log "Generating default icon..."
    python3 - << PYEOF
import struct, zlib

def make_png(size, color_hex):
    r = int(color_hex[1:3], 16)
    g = int(color_hex[3:5], 16)
    b = int(color_hex[5:7], 16)
    raw = b''
    for y in range(size):
        raw += b'\\x00'
        for x in range(size):
            dist = ((x - size//2)**2 + (y - size//2)**2) ** 0.5
            alpha = 255 if dist <= size//2 - 2 else 0
            raw += bytes([r, g, b, alpha])
    def chunk(name, data):
        c = struct.pack('>I', len(data)) + name + data
        return c + struct.pack('>I', zlib.crc32(name + data) & 0xffffffff)
    ihdr = struct.pack('>IIBBBBB', size, size, 8, 6, 0, 0, 0)
    idat = zlib.compress(raw)
    return b'\\x89PNG\\r\\n\\x1a\\n' + chunk(b'IHDR', ihdr) + chunk(b'IDAT', idat) + chunk(b'IEND', b'')

color = "$COLOR" if "$COLOR".startswith("#") else "#2563EB"
for size, path in [(48, "$RES/mipmap-hdpi/ic_launcher.png"),
                   (72, "$RES/mipmap-xhdpi/ic_launcher.png"),
                   (96, "$RES/mipmap-xxhdpi/ic_launcher.png"),
                   (144,"$RES/mipmap-xxxhdpi/ic_launcher.png")]:
    with open(path, 'wb') as f:
        f.write(make_png(size, color))
print("Icons generated")
PYEOF
fi

# ── Step 1: Compile resources ─────────────────────────────────────────────────
log "Step 1/5: Compiling resources..."
$AAPT2 compile --dir "$RES" -o "$BIN/compiled_res/" >> "$LOG_FILE" 2>&1 \
  || fail "aapt2 compile failed"

# ── Step 2: Link resources ────────────────────────────────────────────────────
log "Step 2/5: Linking resources..."
$AAPT2 link \
  -o "$BIN/app-resources.apk" \
  -I "$ANDROID_JAR" \
  --manifest "$BUILD_DIR/AndroidManifest.xml" \
  --java "$BIN/gen" \
  --auto-add-overlay \
  --min-sdk-version 21 \
  --target-sdk-version 28 \
  --version-code "$VERSION_CODE" \
  --version-name "$VERSION_NAME" \
  "$BIN/compiled_res/"*.flat >> "$LOG_FILE" 2>&1 \
  || fail "aapt2 link failed"

# ── Step 3: Compile Java ──────────────────────────────────────────────────────
log "Step 3/5: Compiling Java..."
find "$BIN/gen" -name "*.java" | head -3 >> "$LOG_FILE"
$JAVAC -source 8 -target 8 \
  -classpath "$ANDROID_JAR" \
  -sourcepath "$SRC:$BIN/gen" \
  -d "$BIN/classes" \
  "$SRC/$PKG_PATH/$CLASS_NAME.java" \
  $(find "$BIN/gen" -name "*.java") >> "$LOG_FILE" 2>&1 \
  || fail "javac compilation failed"

# ── Step 4: DEX ──────────────────────────────────────────────────────────────
log "Step 4/5: Converting to DEX..."
$DX --dex --output="$BIN/classes.dex" "$BIN/classes/" >> "$LOG_FILE" 2>&1 \
  || fail "dx failed"

# ── Step 5: Assemble, align, sign ────────────────────────────────────────────
log "Step 5/5: Assembling and signing APK..."
cp "$BIN/app-resources.apk" "$BIN/app-unaligned.apk"
cd "$BIN" && zip -j app-unaligned.apk classes.dex >> "$LOG_FILE" 2>&1
cd "$BUILD_DIR" && zip -r "$BIN/app-unaligned.apk" assets/ >> "$LOG_FILE" 2>&1
cd /

$ZIPALIGN -f -p 4 "$BIN/app-unaligned.apk" "$BIN/app-aligned.apk" >> "$LOG_FILE" 2>&1 \
  || fail "zipalign failed"

$APKSIGNER sign \
  --ks "$KEYSTORE" \
  --ks-pass "pass:$KEYSTORE_PASS" \
  --key-pass "pass:$KEYSTORE_PASS" \
  --ks-key-alias "$KEY_ALIAS" \
  --min-sdk-version 21 \
  --out "$APK_OUT" \
  "$BIN/app-aligned.apk" >> "$LOG_FILE" 2>&1 \
  || fail "apksigner failed"

$APKSIGNER verify "$APK_OUT" >> "$LOG_FILE" 2>&1 \
  || fail "APK signature verification failed"

APK_SIZE=$(stat -c%s "$APK_OUT")
log "=== BUILD SUCCESS === APK size: $APK_SIZE bytes"
echo "done" > "$STATUS_FILE"
