package com.ajgames.app

import `in`.myinnos.androidscratchcard.ScratchCard
import android.os.Bundle
import android.view.View
import android.view.Window
import android.widget.ImageView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity


class RewardActivity : AppCompatActivity() {
    private lateinit var mScratchCard: ScratchCard
    lateinit var backbut: ImageView
    private lateinit var oneScratchCard: ScratchCard
    private lateinit var twoScratchCard: ScratchCard

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_reward)
        mScratchCard = findViewById(R.id.scratchCard)
        oneScratchCard = findViewById(R.id.scratchCard1)
        twoScratchCard = findViewById(R.id.scratchCard2)
        backbut = findViewById(R.id.userbackbut)

        mScratchCard.setOnScratchListener { _, visiblePercent ->
            if (visiblePercent > 0.3) {
                mScratchCard.visibility = View.GONE
                Toast.makeText(this@RewardActivity, "you won reward", Toast.LENGTH_SHORT).show()
            }
        }

        oneScratchCard.setOnScratchListener { _, visiblePercent ->
            if (visiblePercent > 0.3) {
                oneScratchCard.visibility = View.GONE
                Toast.makeText(this@RewardActivity, "try again", Toast.LENGTH_SHORT).show()
            }
        }

        twoScratchCard.setOnScratchListener { _, visiblePercent ->
            if (visiblePercent > 0.3) {
                twoScratchCard.visibility = View.GONE
                 Toast.makeText(this@RewardActivity, "you won reward", Toast.LENGTH_SHORT).show()
            }
        }

        backbut.setOnClickListener {
            onBackPressed()
        }
    }
}