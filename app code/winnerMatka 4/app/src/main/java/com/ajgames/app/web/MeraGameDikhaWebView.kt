package com.ajgames.app.web

import android.annotation.SuppressLint
import android.graphics.Bitmap
import android.os.Bundle
import android.util.Log
import android.view.Window
import android.webkit.*
import android.widget.ImageView
import android.widget.TextView
import androidx.appcompat.app.AppCompatActivity
import com.ajgames.app.R

class MeraGameDikhaWebView : AppCompatActivity() {

    companion object {
        private const val TAG = "WebViewDebug"
    }

    private lateinit var myWebView: WebView
    private lateinit var backBut: ImageView
    private lateinit var topBarTitle: TextView

    private var url: String = ""
    private var check: Boolean = false

    @SuppressLint("SetJavaScriptEnabled")
    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_my_web_view)

        myWebView = findViewById(R.id.mywebView)
        backBut = findViewById(R.id.userbackbut)
        topBarTitle = findViewById(R.id.welcometxt)

        // 🔹 Get intent data
        url = intent.getStringExtra("web_url") ?: ""
        check = intent.getBooleanExtra("status", false)

        Log.d(TAG, "Received URL from Intent: $url")
        Log.d(TAG, "Status flag: $check")

        if (check) {
            topBarTitle.text = "Charts"
        }

        // 🔹 WebView settings
        myWebView.settings.apply {
            javaScriptEnabled = true
            domStorageEnabled = true
            loadsImagesAutomatically = true
            useWideViewPort = true
            loadWithOverviewMode = true
            mixedContentMode = WebSettings.MIXED_CONTENT_ALWAYS_ALLOW
        }

        // 🔹 WebViewClient (page load + errors)
        myWebView.webViewClient = object : WebViewClient() {

            override fun onPageStarted(view: WebView?, url: String?, favicon: Bitmap?) {
                super.onPageStarted(view, url, favicon)
                Log.d(TAG, "Page started loading: $url")
            }

            override fun onPageFinished(view: WebView?, url: String?) {
                super.onPageFinished(view, url)
                Log.d(TAG, "Page finished loading: $url")
            }

            override fun onReceivedError(
                view: WebView?,
                request: WebResourceRequest?,
                error: WebResourceError?
            ) {
                super.onReceivedError(view, request, error)
                Log.e(TAG, "WebView error: ${error?.description}")
            }

            override fun onReceivedHttpError(
                view: WebView?,
                request: WebResourceRequest?,
                errorResponse: WebResourceResponse?
            ) {
                super.onReceivedHttpError(view, request, errorResponse)
                Log.e(
                    TAG,
                    "HTTP error: ${errorResponse?.statusCode} ${errorResponse?.reasonPhrase}"
                )
            }
        }

        // 🔹 WebChromeClient (JS + console errors)
        myWebView.webChromeClient = object : WebChromeClient() {
            override fun onConsoleMessage(consoleMessage: ConsoleMessage?): Boolean {
                Log.d(
                    TAG,
                    "JS Console: ${consoleMessage?.message()} " +
                            "at line ${consoleMessage?.lineNumber()}"
                )
                return true
            }
        }

        // 🔹 Load URL safely
        if (url.isNotEmpty() && url.startsWith("http")) {
            Log.d(TAG, "Loading URL in WebView: $url")
            myWebView.loadUrl(url)
        } else {
            Log.e(TAG, "Invalid or empty URL: $url")
        }

        backBut.setOnClickListener {
            onBackPressed()
        }
    }

    override fun onBackPressed() {
        if (myWebView.canGoBack()) {
            Log.d(TAG, "WebView going back")
            myWebView.goBack()
        } else {
            super.onBackPressed()
        }
    }
}
