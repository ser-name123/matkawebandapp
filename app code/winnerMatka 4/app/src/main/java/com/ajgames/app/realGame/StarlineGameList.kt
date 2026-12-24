package com.ajgames.app.realGame

import android.content.Intent
import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.view.View
import android.view.Window
import android.widget.ImageView
import android.widget.TextView
import com.ajgames.app.R

class StarlineGameList : AppCompatActivity() {
    lateinit var backBUT: ImageView
    lateinit var singledigitImagV: ImageView
    lateinit var singlepanaImagV: ImageView
    lateinit var doublepanaImagV: ImageView
    lateinit var triplepanaImagV: ImageView
    lateinit var getgameid: String
    lateinit var windowtitle: TextView
    lateinit var getgamename: String

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_starline_game_list)

        initvalues()
        backBUT.setOnClickListener {
            onBackPressed()
        }
        singledigitImagV.setOnClickListener {
            callwindow("single_digit")
        }
        singlepanaImagV.setOnClickListener {
            callwindow("single_pana")
        }
        doublepanaImagV.setOnClickListener {
            callwindow("double_pana")
        }
        triplepanaImagV.setOnClickListener {
            callwindow("triple_pana")
        }
    }

    private fun initvalues() {
        backBUT = findViewById(R.id.userbackbut)
        getgameid = intent.getStringExtra("game_id").toString()
        getgamename = intent.getStringExtra("game_name").toString()
        singledigitImagV = findViewById(R.id.substarline_singledigit)
        singlepanaImagV = findViewById(R.id.substarline_singlepana)
        doublepanaImagV = findViewById(R.id.substarline_doublepana)
        triplepanaImagV = findViewById(R.id.substarline_triplepana)
        windowtitle = findViewById(R.id.welcometxt)
        windowtitle.text = getgamename
    }

    private fun callwindow(gametype: String) {
        val intent = Intent(this, StarlineGameBid::class.java)
        intent.putExtra("game_id", getgameid)
        intent.putExtra("game_name", getgamename)
        intent.putExtra("pana", gametype)
        startActivity(intent)
    }
}