package com.ajgames.app.auth

import android.annotation.SuppressLint
import android.content.Context
import android.content.Intent
import android.net.Uri
import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.provider.Settings
import android.text.Editable
import android.text.TextWatcher
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.*
import androidx.core.content.res.ResourcesCompat
import com.google.gson.JsonObject
import com.ajgames.app.Home
import com.ajgames.app.R
import com.ajgames.app.SecurityPinWaliScreen
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.scottyab.showhidepasswordedittext.ShowHidePasswordEditText
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.retrofit.RetrofitClient.env_type
import com.ajgames.app.session.MySession
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class Login : AppCompatActivity() {
   var intentWhatsNumber: String = "null"
    var intentTelegramNumber: String = "null"
    private lateinit var loginBT: Button
    private lateinit var forgotPasswordTV: TextView
    private lateinit var whatsAppNumber: TextView
   private lateinit var callNumber: TextView
    private lateinit var telegramNumber: TextView
    private lateinit var whatsappLinear: LinearLayout
    private lateinit var callLinear: LinearLayout
    private lateinit var telegramLinear: LinearLayout

    private lateinit var signUpTV: TextView
    lateinit var appkey: AppKeyHolderClass
    lateinit var progressBar: View
    private lateinit var phoneET: EditText
    lateinit var passwordET: ShowHidePasswordEditText

    lateinit var session: MySession

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_login)
        
        // Set status bar color to match mainColor
        window.statusBarColor = resources.getColor(R.color.mainColor, theme)
        
        session = MySession(this)

        initValues()
        
        // Handle back button
        val backButton = findViewById<ImageView>(R.id.login_back_button)
        backButton?.setOnClickListener {
            onBackPressed()
        }
        passwordET.addTextChangedListener(object : TextWatcher {
            override fun beforeTextChanged(p0: CharSequence?, p1: Int, p2: Int, p3: Int) {
            }
            override fun onTextChanged(p0: CharSequence?, p1: Int, p2: Int, p3: Int) {
            }
            override fun afterTextChanged(p0: Editable?) {  }
        })
        signUpTV.setOnClickListener {
            val intent = Intent(this, SignUp::class.java)
            intent.flags = Intent.FLAG_ACTIVITY_CLEAR_TASK or Intent.FLAG_ACTIVITY_NEW_TASK
            startActivity(intent)
        }
        forgotPasswordTV.setOnClickListener {
            val intent = Intent(this, ForgotPuranaPassword::class.java)
            startActivity(intent)
        }
        loginBT.setOnClickListener {
            if (validate()) {
                retrofitCalling()
            }
        }
    }

    private fun initValues() {
      //  whatsAppNumber = findViewById(R.id.whatsAppNumber)
       // callNumber = findViewById(R.id.callNumber)
      //  telegramNumber = findViewById(R.id.telegramNumber)
     //   whatsappLinear = findViewById(R.id.whatsLinear)
      //  callLinear = findViewById(R.id.callLinear)
      //  telegramLinear = findViewById(R.id.telegramLinear)
        signUpTV = findViewById(R.id.loginSignUpTV)
        loginBT = findViewById(R.id.loginLoginBT)
        forgotPasswordTV = findViewById(R.id.loginForgotPassword)
        progressBar = findViewById(R.id.progressbar2)
        phoneET = findViewById(R.id.login_user_phone)
        passwordET = findViewById(R.id.loginUserPassword)

      //  whatsAppNumber.text = intentWhatsNumber
      //  callNumber.text = intentWhatsNumber
      //  telegramNumber.text = intentTelegramNumber

      /*  whatsappLinear.setOnClickListener {
            val whatsappMobileNumber = whatsAppNumber.text.toString()
            val uri = Uri.parse("smsto:$whatsappMobileNumber")
            val intent = Intent(Intent.ACTION_SENDTO, uri)
            intent.setPackage("com.whatsapp")
            if (intent.resolveActivity(packageManager) == null) {
                val uri1 = Uri.parse("smsto:$whatsappMobileNumber")
                val intent1 = Intent(Intent.ACTION_SENDTO, uri1)
                intent1.setPackage("com.whatsapp.w4b")
                if (intent.resolveActivity(packageManager) == null) {
                    val url = "https://api.whatsapp.com/send?phone=$whatsappMobileNumber"
                    val i = Intent(Intent.ACTION_VIEW)
                    i.data = Uri.parse(url)
                    startActivity(i)
                } else {
                    startActivity(intent1)
                }
            } else {
                startActivity(Intent.createChooser(intent, ""))
            }

        }
        callLinear.setOnClickListener {
            val whatAppNo = callNumber.text.toString()
            val intent = Intent(Intent.ACTION_DIAL)
            intent.data = Uri.parse("tel:$whatAppNo")
            startActivity(intent)
        }
        telegramLinear.setOnClickListener {
            val intent = telegramIntent(this)
            startActivity(intent)
        }*/

    }

    private fun telegramIntent(context: Context): Intent {
        val intent: Intent?
        val telephoneNo = telegramNumber.text.toString()
        intent = try {
            try {
                context.packageManager.getPackageInfo("org.telegram.messenger", 0)
            } catch (e: Exception) {
                context.packageManager.getPackageInfo("org.thunderdog.challegram", 0)
            }
            Intent(Intent.ACTION_VIEW, Uri.parse("tg://resolve?domain=${telephoneNo}"))
        } catch (e: Exception) {
            Intent(Intent.ACTION_VIEW, Uri.parse("http://www.telegram.me/$telephoneNo"))
        }
        return intent!!
    }

    private fun myHideShowProgress(check: Boolean) {
        if (check) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE, WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        } else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }

    }

    private fun mobileCheck(): Boolean {
        if (phoneET.text.isEmpty()) {
            phoneET.error = "Enter Number"
            return false
        } else if (phoneET.text.length <= 9) {
            phoneET.error = "Enter Valid Phone Number"
            return false
        }
        return true
    }

    private fun validate(): Boolean {
        var chck = true
        if (!mobileCheck())
            chck = false
        if (passwordET.text.isEmpty()) {
            passwordET.error = "Enter Password"
            chck = false
        } else if (passwordET.text.length <= 5) {
            passwordET.error = "Should be more then 6 character"
            chck = false
        }
        return chck
    }

    @SuppressLint("HardwareIds")
    private fun retrofitCalling() {
        val deviceId = Settings.Secure.getString(applicationContext.contentResolver, Settings.Secure.ANDROID_ID)
        val appkey = AppKeyHolderClass()
        appkey.getAppKey()
        myHideShowProgress(true)
        val mobile = phoneET.text.toString().trim()
        val pass = passwordET.text.toString().trim()
        val jsonValues = JsonObject()
        jsonValues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonValues.addProperty("env_type", env_type)
        jsonValues.addProperty("mobile", mobile)
        jsonValues.addProperty("password", pass)
        jsonValues.addProperty("device_id", deviceId)
        RetrofitClient.service.userlogin(jsonValues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                    if (response.isSuccessful) {
                        val msg = response.body()?.get("msg").toString().replace("\"", "")
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")
                        if (status.equals("true")) {
                            val username =
                                response.body()?.get("user_name").toString().replace("\"", "")
                            val userid = response.body()?.get("unique_token").toString()
                                .replace("\"", "")
                            val mobileNum =
                                response.body()?.get("mobile").toString().replace("\"", "")
                            val mobileContact =
                                response.body()?.get("mobile_no").toString().replace("\"", "")
                            response.body()?.get("security_pin").toString().replace("\"", "")

                            myHideShowProgress(false)

                            session.setLogin(true)
                            session.setSession_userid(userid)
                            session.setSession_username(username)
                            session.setSession_usermobile(mobile)
                            session.setSession_Whatappnumber(mobileContact)
                            

                            val intent = Intent(this@Login, Home::class.java)
                            intent.flags =
                                Intent.FLAG_ACTIVITY_CLEAR_TASK or Intent.FLAG_ACTIVITY_NEW_TASK
                            startActivity(intent)

                        finish()

                        } else {
                            Toast.makeText(this@Login,msg,Toast.LENGTH_LONG).show()
                            myHideShowProgress(false)
                        }
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(this@Login, "Unable to Connect to Internet", Toast.LENGTH_LONG)
                        .show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun retrofitGetContactPhoneNumbers() {
        val jsonValues = JsonObject()
        jsonValues.addProperty("env_type", env_type)
        jsonValues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        RetrofitClient.service.socialDataGet(jsonValues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>) {
                    if (response.isSuccessful) {
                        val status = response.body()?.get("status")?.asBoolean
                        if (status!!) {

                            val whatsResponse = response.body()?.get("mobile_no")!!.asString
                            val telegramResponse = response.body()?.get("telegram_no")!!.asString
                            intentWhatsNumber = whatsResponse
                            intentTelegramNumber = telegramResponse

                            whatsAppNumber.text = intentWhatsNumber
                            callNumber.text = intentWhatsNumber
                            telegramNumber.text = intentTelegramNumber

                        } else {
                            Toast.makeText(applicationContext,
                                "No contact detail found",
                                Toast.LENGTH_LONG).show()
                        }
                    }


}

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG).show()
                }
            })
    }





}