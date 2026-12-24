package com.ajgames.app.web

import android.annotation.SuppressLint
import android.app.Activity
import android.content.Intent
import android.graphics.Bitmap
import android.net.Uri
import android.os.Bundle
import android.util.Log
import android.view.Window
import android.webkit.*
import android.widget.ImageView
import android.widget.TextView
import androidx.appcompat.app.AppCompatActivity
import com.google.gson.JsonParser
import com.ajgames.app.R
import androidx.activity.OnBackPressedCallback

class PaymentWebViewActivity : AppCompatActivity() {

    companion object {
        private const val TAG = "PaymentWebView"
        private const val FILE_CHOOSER_REQUEST_CODE = 2001
        const val RETURN_URL_IDENTIFIER = "payment/return"
        const val RETURN_URL_IDENTIFIER_ALT = "payment/success"
    }

    private lateinit var myWebView: WebView
    private lateinit var backBut: ImageView
    private lateinit var topBarTitle: TextView

    private var url: String = ""
    private var filePathCallback: ValueCallback<Array<Uri>>? = null

    @SuppressLint("SetJavaScriptEnabled")
    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_my_web_view)

        myWebView = findViewById(R.id.mywebView)
        backBut = findViewById(R.id.userbackbut)
        topBarTitle = findViewById(R.id.welcometxt)

        topBarTitle.text = "Secure Payment"

        url = intent.getStringExtra("web_url") ?: ""

        myWebView.settings.apply {
            javaScriptEnabled = true
            domStorageEnabled = true
            allowFileAccess = true
            allowContentAccess = true
            loadsImagesAutomatically = true
            useWideViewPort = true
            loadWithOverviewMode = true
            mixedContentMode = WebSettings.MIXED_CONTENT_ALWAYS_ALLOW
        }

        myWebView.webChromeClient = object : WebChromeClient() {
            override fun onShowFileChooser(
                webView: WebView?,
                filePathCallback: ValueCallback<Array<Uri>>?,
                fileChooserParams: FileChooserParams?
            ): Boolean {
                this@PaymentWebViewActivity.filePathCallback?.onReceiveValue(null)
                this@PaymentWebViewActivity.filePathCallback = filePathCallback

                return try {
                    val intent = Intent(Intent.ACTION_GET_CONTENT).apply {
                        addCategory(Intent.CATEGORY_OPENABLE)
                        type = "image/*"
                    }
                    startActivityForResult(
                        Intent.createChooser(intent, "Select Payment Screenshot"),
                        FILE_CHOOSER_REQUEST_CODE
                    )
                    true
                } catch (e: Exception) {
                    this@PaymentWebViewActivity.filePathCallback = null
                    false
                }
            }
        }

        myWebView.webViewClient = object : WebViewClient() {
            override fun onPageStarted(view: WebView?, url: String?, favicon: Bitmap?) {
                super.onPageStarted(view, url, favicon)
                Log.d(TAG, "Page started: $url")
                
                if (url != null && (url.contains(RETURN_URL_IDENTIFIER) || url.contains(RETURN_URL_IDENTIFIER_ALT))) {
                    // Hide WebView immediately so user doesn't see JSON
                    myWebView.visibility = android.view.View.INVISIBLE
                }
            }

            override fun onPageFinished(view: WebView?, url: String?) {
                super.onPageFinished(view, url)
                Log.d(TAG, "Page finished: $url")

                if (url != null && (url.contains(RETURN_URL_IDENTIFIER) || url.contains(RETURN_URL_IDENTIFIER_ALT))) {
                    // Extract JSON from body
                    extractJsonResponse()
                }
            }

            override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                val url = request?.url?.toString()
                if (url != null && url.startsWith("winnermatka://payment-success")) {
                    val resultIntent = Intent()
                    resultIntent.putExtra("payment_status", "success")
                    setResult(Activity.RESULT_OK, resultIntent)
                    finish()
                    return true
                }
                if (url != null && (url.contains(RETURN_URL_IDENTIFIER) || url.contains(RETURN_URL_IDENTIFIER_ALT))) {
                    // Allow it to load so we can parse the content in onPageFinished
                    return false
                }
                
                // Handle Paytm Deep Links
                if (url != null && url.startsWith("paytmmp://")) {
                    try {
                        val intent = android.content.Intent(android.content.Intent.ACTION_VIEW, android.net.Uri.parse(url))
                        startActivity(intent)
                    } catch (e: Exception) {
                        Log.e(TAG, "Error opening Paytm", e)
                        // Show user friendly message if Paytm is not installed
                        androidx.appcompat.app.AlertDialog.Builder(this@PaymentWebViewActivity)
                            .setTitle("Paytm Missing")
                            .setMessage("Please install Paytm to access this feature")
                            .setPositiveButton("OK", null)
                            .show()
                    }
                    // Return true to indicate we handled the URL (or decided not to load it in WebView)
                    // This prevents the "Webpage not found" error in the WebView
                    return true
                }
                
                return super.shouldOverrideUrlLoading(view, request)
            }
        }

        if (url.isNotEmpty()) {
            myWebView.loadUrl(url)
        } else {
            finish()
        }

        // Register the back press callback
        onBackPressedDispatcher.addCallback(this, object : OnBackPressedCallback(true) {
            override fun handleOnBackPressed() {
                if (myWebView.canGoBack()) {
                    myWebView.goBack()
                } else {
                    isEnabled = false
                    onBackPressedDispatcher.onBackPressed()
                }
            }
        })

        backBut.setOnClickListener {
            onBackPressedDispatcher.onBackPressed()
        }
    }

    @Deprecated("Deprecated in Java")
    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        if (requestCode == FILE_CHOOSER_REQUEST_CODE) {
            val result: Array<Uri>? = if (resultCode == Activity.RESULT_OK && data != null) {
                val dataUri = data.data
                if (dataUri != null) arrayOf(dataUri) else null
            } else null
            filePathCallback?.onReceiveValue(result)
            filePathCallback = null
            return
        }
        super.onActivityResult(requestCode, resultCode, data)
    }

    private fun extractJsonResponse() {
        myWebView.evaluateJavascript("(function() { return document.getElementsByTagName('body')[0].innerText; })();") { value ->
            try {
                // The value is a JS string, it might be wrapped in quotes and escaped
                var jsonStr = value
                if (jsonStr.startsWith("\"") && jsonStr.endsWith("\"")) {
                    jsonStr = jsonStr.substring(1, jsonStr.length - 1)
                    // Unescape if needed
                    jsonStr = jsonStr.replace("\\\"", "\"").replace("\\\\", "\\")
                }

                Log.d(TAG, "Extracted JSON: $jsonStr")
                
                val jsonObject = JsonParser.parseString(jsonStr).asJsonObject
                
                // New API structure: {"status":true,"msg":"Wallet credited","amount":"1"}
                var isSuccess = false
                
                if (jsonObject.has("status")) {
                    val statusElement = jsonObject.get("status")
                    if (statusElement.isJsonPrimitive) {
                        if (statusElement.asJsonPrimitive.isBoolean) {
                            isSuccess = statusElement.asBoolean
                        } else if (statusElement.asJsonPrimitive.isString) {
                            val statusStr = statusElement.asString.lowercase()
                            isSuccess = statusStr == "success" || statusStr == "true"
                        }
                    }
                }
                
                // Also check msg as fallback
                if (!isSuccess && jsonObject.has("msg")) {
                    val msg = jsonObject.get("msg").asString.lowercase()
                    if (msg.contains("credited") || msg.contains("success")) {
                        isSuccess = true
                    }
                }

                if (isSuccess) {
                     setResult(Activity.RESULT_OK)
                     finish()
                }
                
            } catch (e: Exception) {
                Log.e(TAG, "Error parsing payment response", e)
            }
        }
    }


}
