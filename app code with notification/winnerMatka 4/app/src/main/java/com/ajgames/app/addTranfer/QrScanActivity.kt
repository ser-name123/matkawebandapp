package com.ajgames.app.addTranfer

import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.view.Window
import android.widget.ImageView
import com.ajgames.app.R

class QrScanActivity : AppCompatActivity() {

    private lateinit var userback: ImageView

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_qr_scan)
        userback = findViewById(R.id.userbackbut)

        userback.setOnClickListener {
            onBackPressed()
        }
    }
}