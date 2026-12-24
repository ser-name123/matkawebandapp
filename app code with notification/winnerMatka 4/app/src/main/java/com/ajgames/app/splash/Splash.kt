package com.ajgames.app.splash

import android.content.Intent
import android.graphics.Color
import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.os.Handler
import android.os.Looper
import android.view.Gravity
import android.view.View
import android.view.Window
import android.widget.FrameLayout
import android.widget.Toast
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.Home
import com.ajgames.app.R
import com.ajgames.app.SecurityPinWaliScreen
import com.ajgames.app.auth.Login
import com.ajgames.app.auth.SignUp
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.retrofit.RetrofitClient.env_type
import com.ajgames.app.session.MySession
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class Splash : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_splash)
        Handler(Looper.getMainLooper()).postDelayed({
            val setKey = AppKeyHolderClass()
            setKey.setAppKey("SgRTXsywVmWteEBLlYWecwgbDiHwlh")
            if (MySession(applicationContext).getLogin()) {
                val i = Intent(applicationContext, Home::class.java)
                startActivity(i)
                finish()
            } else {
                val i = Intent(applicationContext, Login::class.java)
                startActivity(i)
                finish()
            }

        }, 900)
       // retrofitGetAppKey()

    }

    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)

        if (requestCode == 120) {
            if (resultCode == RESULT_OK) {
                val response_status = data?.getStringExtra("Result").toString()
                if (response_status.equals("Success")) {
                    System.out.println("final call -------->")
                } else {
                    val snak = Snackbar.make(
                        findViewById(android.R.id.content),
                        "Something went wrong! \n Request is not processed",
                        Snackbar.LENGTH_LONG
                    )
                    val view: View = snak.view
                    val params = view.layoutParams as FrameLayout.LayoutParams
                    params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                    view.layoutParams = params
                    snak.setBackgroundTint(Color.RED)
                    snak.show()
                    Handler().postDelayed({}, 200)
                }
            }
            if (resultCode == RESULT_CANCELED) {
                val snak = Snackbar.make(
                    findViewById(android.R.id.content),
                    "Something went wrong! \n Request is not processed",
                    Snackbar.LENGTH_LONG
                )
                val view: View = snak.view
                val params = view.layoutParams as FrameLayout.LayoutParams
                params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                view.layoutParams = params
                snak.setBackgroundTint(Color.RED)
                snak.show()
                Handler().postDelayed({}, 200)
            }
        }
    }

    private fun retrofitGetAppKey() {
        val jsonValues = JsonObject()
        jsonValues.addProperty("env_type", env_type)
        RetrofitClient.service.AppKeyget(jsonValues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status")?.asBoolean
                    val msg = response.body()?.get("msg")?.asString
                    if (status!!) {
                        val appKey = response.body()?.get("app_key")!!.asString
                        System.out.println(appKey);

                        Encrypt().cryptop(appKey)

                    } else {
                        Toast.makeText(applicationContext, msg, Toast.LENGTH_LONG).show()
                    }
                }
            }
            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                Toast.makeText(applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG).show()
            }
        })
    }

    private inner class Encrypt {
        fun cryptop(args: String) {
            val k = -3
            encode(args, k)
        }

        fun encode(str: String, k: Int): String {
            var encodedString = ""
            var nothingencoded = ""

            for (i in 0 until 15) {
                val char = str[i]
                val charCode = char.toInt()
                val newChar2 = charCode.toChar()
                nothingencoded += newChar2
            }

            for (i in 15 until str.length) {
                val char = str[i]
                val charCode = char.toInt()
                val newCharCode = charCode + k
                val newChar = newCharCode.toChar()

                if (newCharCode > 122) {
                    val newCharCode2 = newCharCode + 26
                    val newChar2 = newCharCode2.toChar()
                    encodedString += newChar2
                }
                else if (newCharCode in 91..96) {
                    val newCharCode2 = newCharCode + 26
                    val newChar2 = newCharCode2.toChar()
                    encodedString += newChar2
                } else if (newCharCode < 65) {
                    val newCharCode2 = newCharCode + 26
                    val newChar2 = newCharCode2.toChar()
                    encodedString += newChar2
                } else {
                    encodedString += newChar
                }
            }
            val setKey = AppKeyHolderClass()
            setKey.setAppKey(nothingencoded + encodedString)
            return nothingencoded + encodedString
        }
    }
}