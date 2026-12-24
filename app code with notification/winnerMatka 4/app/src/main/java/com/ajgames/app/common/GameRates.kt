package com.ajgames.app.common

import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.*
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.GridLayoutManager
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.session.MySession
import com.ajgames.app.AdapterSare.GameRateGridAdapter
import com.google.gson.JsonObject
import com.ajgames.app.R
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient.env_type
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class GameRates : AppCompatActivity() {
    lateinit var session: MySession
    lateinit var backbut: ImageView
    lateinit var recyclerView: RecyclerView
    lateinit var progressBar: RelativeLayout
    lateinit var appKey: AppKeyHolderClass
    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_game_rate)
        
        // Set status bar color to match mainColor
        window.statusBarColor = ContextCompat.getColor(this, R.color.mainColor)
        
        session = MySession(applicationContext)
        initvalues()
        retrofitcalling()
        backbut.setOnClickListener {
            onBackPressed()
        }
    }

    private fun initvalues() {
        backbut = findViewById(R.id.userbackbut)
        recyclerView = findViewById(R.id.game_rate_recyclerview)
        progressBar = findViewById(R.id.progressbar2)
        
        // Setup RecyclerView with GridLayoutManager (3 columns)
        recyclerView.layoutManager = GridLayoutManager(this, 3)
        recyclerView.setHasFixedSize(true)


    }

    private fun retrofitcalling() {
        myHideShowProgress(true)
        val jsonValues = JsonObject()
        jsonValues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonValues.addProperty("env_type", env_type)
        RetrofitClient.service.Maingamerates(jsonValues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")

                        if (status.equals("true")) {
                            val gameObject: JsonObject
                            val gamerateObject =
                                response.body()?.getAsJsonArray("game_rates")!!
                            gameObject = gamerateObject[0] as JsonObject
                            val singleVal = gameObject.get("single_digit_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("single_digit_val_2")
                                .toString().replace("\"", "")
                            val jodiVal = gameObject.get("jodi_digit_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("jodi_digit_val_2")
                                .toString().replace("\"", "")
                            val singlePanaVal = gameObject.get("single_pana_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("single_pana_val_2")
                                .toString().replace("\"", "")
                            val doubleVal = gameObject.get("double_pana_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("double_pana_val_2")
                                .toString().replace("\"", "")
                            val trippleVal = gameObject.get("tripple_pana_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("tripple_pana_val_2")
                                .toString().replace("\"", "")
                            val halfVal = gameObject.get("half_sangam_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("half_sangam_val_2")
                                .toString().replace("\"", "")
                            val fullVal = gameObject.get("full_sangam_val_1").toString()
                                .replace("\"", "") + "-" + gameObject.get("full_sangam_val_2")
                                .toString().replace("\"", "")

                            val gameNamelist = arrayOf(
                                "Single Digit",
                                "Jodi Digit",
                                "Single Panna",
                                "Double Panna",
                                "Tripple Panna",
                                "Half Sangam",
                                "Full Sangam"
                            )
                            // Format rates - first 3 use "-" format, last 4 use "Ka" format
                            fun formatKaRate(rateString: String): String {
                                val parts = rateString.split("-")
                                return if (parts.size >= 2) {
                                    "10 Ka ${parts[1].trim()}"
                                } else {
                                    rateString // Fallback to original if format is unexpected
                                }
                            }
                            
                            val formattedRates = arrayOf(
                                singleVal, // "10-100"
                                jodiVal, // "10-1000"
                                singlePanaVal, // "10-1500"
                                formatKaRate(doubleVal), // "10 Ka 3000"
                                formatKaRate(trippleVal), // "10 Ka 7000"
                                formatKaRate(halfVal), // "10 Ka 10000"
                                formatKaRate(fullVal) // "10 Ka 100000"
                            )
                            
                            recyclerView.adapter =
                                GameRateGridAdapter(applicationContext, gameNamelist, formattedRates)
                            myHideShowProgress(false)
                        } else {
                            Toast.makeText(
                                applicationContext,
                                "Invalid User!",
                                Toast.LENGTH_LONG
                            ).show()
                            myHideShowProgress(false)
                        }
                    }

                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)

                }
            })
    }

    private fun myHideShowProgress(check: Boolean) {
        if (check) {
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