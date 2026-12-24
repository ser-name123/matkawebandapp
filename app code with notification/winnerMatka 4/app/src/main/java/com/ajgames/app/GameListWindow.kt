package com.ajgames.app

import android.content.Intent
import android.os.Bundle
import android.view.Gravity
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.FrameLayout
import android.widget.ImageView
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.bid.BidScreen
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.retrofit.RetrofitClient.env_type
import com.ajgames.app.session.MySession
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class GameListWindow : AppCompatActivity() {
    
    // Changed specific ImageViews to generic View to handle CardViews
    lateinit var userback: ImageView
    lateinit var appKey: AppKeyHolderClass
    lateinit var session: MySession
    lateinit var singledigitBut: View 
    lateinit var progressBar: View
    lateinit var jodiDigitBut: View
    lateinit var singlepanatBut: View
    lateinit var doublepanaBut: View
    lateinit var tripplepanaBut: View
    lateinit var halfsangamBut: View
    lateinit var fullsangamBut: View
    lateinit var windowtitle: TextView
    
    var game_idget: String = "none"
    var game_nameget: String = "none"
    var get_Status: String = "1"

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_game_list_window)

        // Initialize Session and Views
        session = MySession(applicationContext)
        
        // These IDs must match the ID on the CardView in XML
        singledigitBut = findViewById(R.id.singledigitgame)
        jodiDigitBut = findViewById(R.id.jodidigitgame)
        singlepanatBut = findViewById(R.id.singlepanagame)
        doublepanaBut = findViewById(R.id.doublepanagame)
        tripplepanaBut = findViewById(R.id.triplepanagame)
        halfsangamBut = findViewById(R.id.halfsangamgame)
        fullsangamBut = findViewById(R.id.fullsangamgame)
        
        userback = findViewById(R.id.userbackbut)
        progressBar = findViewById(R.id.progressbar2)
        windowtitle = findViewById(R.id.welcometxt)

        // Get Intent Data
        game_idget = intent.getStringExtra("game_id").toString()
        game_nameget = intent.getStringExtra("game_name").toString()
        windowtitle.text = game_nameget

        retrofitCheckGameStatus()

        userback.setOnClickListener {
            onBackPressed()
        }

        singledigitBut.setOnClickListener {
            openBidWindow("single_digit")
        }

        jodiDigitBut.setOnClickListener {
            if (get_Status == "2") {
                showSessionClosedSnackbar()
            } else {
                openBidWindow("jodi_digit")
            }
        }

        singlepanatBut.setOnClickListener {
            openBidWindow("single_pana")
        }

        doublepanaBut.setOnClickListener {
            openBidWindow("double_pana")
        }

        tripplepanaBut.setOnClickListener {
            openBidWindow("triple_pana")
        }

        halfsangamBut.setOnClickListener {
            if (get_Status == "2") {
                showSessionClosedSnackbar()
            } else {
                openBidWindow("half_sangam")
            }
        }

        fullsangamBut.setOnClickListener {
            if (get_Status == "2") {
                showSessionClosedSnackbar()
            } else {
                openBidWindow("full_sangam")
            }
        }
    }

    private fun showSessionClosedSnackbar() {
        val snak = Snackbar.make(
            findViewById(android.R.id.content),
            "Sorry session close for now",
            Snackbar.LENGTH_LONG
        )
        val view: View = snak.view
        val params = view.layoutParams as FrameLayout.LayoutParams
        params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
        view.layoutParams = params
        snak.show()
    }

    private fun openBidWindow(gametype: String) {
        val intent = Intent(applicationContext, BidScreen::class.java)
        intent.putExtra("game_type", gametype)
        intent.putExtra("game_id", game_idget)
        intent.putExtra("game_name", game_nameget)
        intent.putExtra("game_status", get_Status)
        startActivity(intent)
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

    private fun retrofitCheckGameStatus() {
        val uniqueToken = session.getSession_userid()
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("game_id", game_idget)
        jsonvalues.addProperty("unique_token", uniqueToken)

        RetrofitClient.service.Checkgamestatus(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        response.body()?.get("msg").toString().replace("\"", "")
                        val game_status =
                            response.body()?.get("game_status").toString().replace("\"", "")
                        get_Status = game_status
                    }
                    myHideShowProgress(false)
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
}