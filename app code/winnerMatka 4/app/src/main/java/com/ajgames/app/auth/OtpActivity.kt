package com.ajgames.app.auth

import android.annotation.SuppressLint
import android.content.Intent
import android.graphics.Color
import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.provider.Settings
import android.view.Gravity
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.Button
import android.widget.EditText
import android.widget.FrameLayout
import android.widget.TextView
import android.widget.Toast
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.Home
import com.ajgames.app.R
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.session.MySession
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class OtpActivity : AppCompatActivity() {

    lateinit var otpEt: EditText
    lateinit var submitBut: Button
    lateinit var progressBar: View

    lateinit var otpMsg: TextView

    private var mobile_number=""
    private var password=""
    private var name=""
    private var otpNum=""
    lateinit var session: MySession

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        super.onCreate(savedInstanceState)
        supportActionBar?.hide()
        setContentView(R.layout.activity_otp)
        session = MySession(this)
        mobile_number =intent.getStringExtra("mobile_number")!!
        password =intent.getStringExtra("password")!!
        name =intent.getStringExtra("name")!!
        otpNum =intent.getStringExtra("otp_text")!!


        progressBar=findViewById(R.id.progressbar2)
        otpEt=findViewById(R.id.etOtp)
        submitBut=findViewById(R.id.btnVerify)
        otpMsg=findViewById(R.id.tvOTPSentMessage)
        otpMsg.text = "\"We have sent OTP for verification \n +91"+mobile_number

        submitBut.setOnClickListener {
            if(otpEt.text.toString().isEmpty() ) {
                otpEt.error = "Can't be Empty!"
            }else if(otpEt.text.toString().trim().length!=4){
                otpEt.error = "Enter 4 digit OTP"
            }else if(otpEt.text.toString().trim()!=otpNum){
                otpEt.error = "You enter invalid otp"
            }else{
                retrofitcalling_Signup()
            }
        }

    }



    private fun retrofitcalling_Signup() {
        myHideShowProgress(true)
        val usernamestr=name
        val phonenumberstr=mobile_number
        val passwordstr=password


        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", RetrofitClient.env_type)
        jsonvalues.addProperty("name", usernamestr)
        jsonvalues.addProperty("mobile", phonenumberstr)
        jsonvalues.addProperty("password", passwordstr)

        RetrofitClient.service.registeruser(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val msg = response.body()?.get("msg").toString().replace("\"", "")
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")

                        if (status.equals("true")) {
                            val snack2 = Snackbar.make(
                                findViewById(android.R.id.content),
                                msg,
                                Snackbar.LENGTH_LONG
                            )
                            val view: View = snack2.view
                            val params = view.layoutParams as FrameLayout.LayoutParams
                            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                            view.layoutParams = params
                            snack2.setBackgroundTint(Color.GREEN)
                            snack2.setTextColor(Color.BLACK)
                            snack2.show()
                            gotoactivity()
                            myHideShowProgress(false)
                        } else {
                            val snack2 = Snackbar.make(
                                findViewById(android.R.id.content),
                                msg,
                                Snackbar.LENGTH_LONG
                            )
                            val view: View = snack2.view
                            val params = view.layoutParams as FrameLayout.LayoutParams
                            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                            view.layoutParams = params
                            snack2.setBackgroundTint(Color.RED)
                            snack2.setTextColor(Color.WHITE)
                            snack2.show()
                            myHideShowProgress(false)
                        }
                    }

                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG).show()
                    myHideShowProgress(false)
                }
            })
    }


    private fun myHideShowProgress(check:Boolean) {
        if(check) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE,
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE
            )
        }
        else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }
    }




    private fun gotoactivity() {
        retrofitcallingLogin()
    }

    @SuppressLint("HardwareIds")
    private fun retrofitcallingLogin() {
        myHideShowProgress(true)
        val checkDeviceId =
            Settings.Secure.getString(
                applicationContext.contentResolver,
                Settings.Secure.ANDROID_ID
            )
        val phonenumberstr=mobile_number
        val passwordstr=password

        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", RetrofitClient.env_type)
        jsonvalues.addProperty("mobile", phonenumberstr)
        jsonvalues.addProperty("password", passwordstr)
        jsonvalues.addProperty("device_id", checkDeviceId)
        RetrofitClient.service.userlogin(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val msg = response.body()?.get("msg").toString().replace("\"", "")
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")
                        if (status.equals("true")) {

                            val username =
                                response.body()?.get("user_name").toString().replace("\"", "")
                            val userid = response.body()?.get("unique_token").toString()
                                .replace("\"", "")
                            val mobile =
                                response.body()?.get("mobile").toString().replace("\"", "")
                            val mobileContact =
                                response.body()?.get("mobile_no").toString().replace("\"", "")

                            session.setLogin(true)
                            session.setSession_userid(userid)
                            session.setSession_username(username)
                            session.setSession_usermobile(mobile)
                            session.setSession_Whatappnumber(mobileContact)
                            val intent = Intent(this@OtpActivity, Home::class.java)
                            intent.flags =
                                Intent.FLAG_ACTIVITY_CLEAR_TASK or Intent.FLAG_ACTIVITY_NEW_TASK
                            startActivity(intent)

                            myHideShowProgress(false)
                        } else {
                            Toast.makeText(
                                applicationContext,
                                msg,
                                Toast.LENGTH_LONG
                            ).show()
                            myHideShowProgress(false)
                        }
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG).show()
                    myHideShowProgress(false)

                }
            })
    }
}