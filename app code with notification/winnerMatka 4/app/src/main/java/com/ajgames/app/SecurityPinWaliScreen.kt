package com.ajgames.app

import android.annotation.SuppressLint
import android.content.Context
import android.content.Intent
import android.graphics.Color
import android.net.Uri
import android.os.*
import android.util.Log
import android.view.Gravity
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import com.goodiebag.pinview.Pinview
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.auth.Login
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.session.MySession
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

@Suppress("DEPRECATION")
class SecurityPinWaliScreen : AppCompatActivity() {

    private lateinit var pinView: Pinview
    private lateinit var session: MySession
    private lateinit var progressBar: RelativeLayout
    private lateinit var wanumberTV: TextView
    private lateinit var forgotpinlayout: LinearLayout

    private lateinit var username: String
    private lateinit var mobile: String
    private lateinit var userid: String
    private lateinit var message: String
    private lateinit var callingActivityName: String
    private lateinit var whatsappMobileNumber: String

    private var invalidPinCounter = 5
    private var settingCheck = true

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_security_pin)

        initValues()

        // ✅ Pinview callback (replacement for PassCodeView)
      pinView.setPinViewEventListener { pinview, _ ->
    val pin = pinview.value ?: return@setPinViewEventListener

    if (pin.length == 4) {
        invalidPinCounter--
        if (invalidPinCounter > 0) {
            retrofitSecurityPinCheck(pin)
        } else {
            displayMessageActivity()
        }
    }
}


        forgotpinlayout.setOnClickListener {
            whatsAppFunction()
        }
    }

    private fun initValues() {
        progressBar = findViewById(R.id.progressbar2)
        pinView = findViewById(R.id.pass_code_view)
        forgotpinlayout = findViewById(R.id.Security_forgetpin)
        wanumberTV = findViewById(R.id.security_WAnumber)

        session = MySession(this)

        callingActivityName = intent.getStringExtra("calling_activity").orEmpty()

        if (
            callingActivityName == "HomePage" ||
            callingActivityName == "FundWithdrawMoney" ||
            callingActivityName == "UserWalletPaisa"
        ) {
            whatsappMobileNumber = session.getSession_Whatappnumber()
            wanumberTV.text = whatsappMobileNumber
            userid = session.getSession_userid()
            username = session.getSession_username()
            mobile = session.getSession_usermobile()
            message = "success"
        } else {
            username = intent.getStringExtra("user_name").orEmpty()
            userid = intent.getStringExtra("unique_token").orEmpty()
            mobile = intent.getStringExtra("mobile").orEmpty()
            message = intent.getStringExtra("msg").orEmpty()
            whatsappMobileNumber = intent.getStringExtra("mobile_contact").orEmpty()
            wanumberTV.text = whatsappMobileNumber
        }
    }

    private fun vibrate() {
        val vibrator = getSystemService(Context.VIBRATOR_SERVICE) as Vibrator
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            vibrator.vibrate(
                VibrationEffect.createOneShot(
                    200,
                    VibrationEffect.DEFAULT_AMPLITUDE
                )
            )
        } else {
            vibrator.vibrate(200)
        }
    }

    @SuppressLint("QueryPermissionsNeeded")
    private fun whatsAppFunction() {
        val uri = Uri.parse("smsto:$whatsappMobileNumber")
        val intent = Intent(Intent.ACTION_SENDTO, uri)
        intent.setPackage("com.whatsapp")

        if (intent.resolveActivity(packageManager) == null) {
            val intent1 = Intent(Intent.ACTION_SENDTO, uri)
            intent1.setPackage("com.whatsapp.w4b")
            if (intent1.resolveActivity(packageManager) == null) {
                val url = "https://api.whatsapp.com/send?phone=$whatsappMobileNumber"
                startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
            } else {
                startActivity(intent1)
            }
        } else {
            startActivity(Intent.createChooser(intent, ""))
        }
    }

    private fun finalCall() {
        if (!settingCheck) return
        settingCheck = false

        when (callingActivityName) {
            "UserWalletPaisa", "FundWithdrawMoney" -> {
                val intent = Intent()
                intent.putExtra("Result", "Success")
                setResult(RESULT_OK, intent)
                finish()
            }
            else -> {
                session.setLogin(true)
                session.setSession_userid(userid)
                session.setSession_username(username)
                session.setSession_usermobile(mobile)
                session.setSession_Whatappnumber(whatsappMobileNumber)

                val intent = Intent(this, Home::class.java)
                intent.flags =
                    Intent.FLAG_ACTIVITY_CLEAR_TASK or Intent.FLAG_ACTIVITY_NEW_TASK
                startActivity(intent)
            }
        }
    }

    private fun displayMessageActivity() {
        val snack = Snackbar.make(
            findViewById(android.R.id.content),
            "Sorry, you have exceeded the maximum number of attempts",
            Snackbar.LENGTH_LONG
        )

        val view = snack.view
        val params = view.layoutParams as FrameLayout.LayoutParams
        params.gravity = Gravity.TOP or Gravity.CENTER_HORIZONTAL
        view.layoutParams = params

        snack.setBackgroundTint(Color.RED)
        snack.show()

        Handler(Looper.getMainLooper()).postDelayed({
            if (callingActivityName == "FundWithdrawMoney") {
                onBackPressed()
            } else {
                startActivity(
                    Intent(this, Login::class.java).apply {
                        flags = Intent.FLAG_ACTIVITY_CLEAR_TASK
                    }
                )
                onBackPressed()
            }
        }, 1000)
    }

    private fun retrofitSecurityPinCheck(pinEntered: String) {
        myHideShowProgress(true)

        val jsonValues = JsonObject().apply {
            addProperty("app_key", AppKeyHolderClass().getAppKey())
            addProperty("env_type", RetrofitClient.env_type)
            addProperty("unique_token", userid)
            addProperty("security_pin", pinEntered)
        }

        RetrofitClient.service.securityPinCheck(jsonValues)
            .enqueue(object : Callback<JsonObject> {

                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val msg = response.body()?.get("msg")?.asString.orEmpty()
                        val status = response.body()?.get("status")?.asString.orEmpty()

                        if (status == "true") {
                            finalCall()
                        } else {
                            if (invalidPinCounter > 0) {
                                Snackbar.make(
                                    findViewById(android.R.id.content),
                                    "$msg\nYou have $invalidPinCounter attempt left",
                                    Snackbar.LENGTH_LONG
                                ).apply {
                                    setBackgroundTint(Color.RED)
                                    show()
                                }
                                vibrate()
                                pinView.clearValue()
                            }
                        }
                    }
                    myHideShowProgress(false)
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun myHideShowProgress(show: Boolean) {
        if (show) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE,
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE
            )
        } else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }
    }
}
