package com.ajgames.app.AdapterSare

import android.annotation.SuppressLint
import android.content.Context
import android.content.Intent
import android.graphics.Color
import android.os.Build
import android.os.Vibrator
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ImageView
import android.widget.LinearLayout
import android.widget.RelativeLayout
import android.widget.TextView
import android.widget.Toast
import androidx.annotation.RequiresApi
import androidx.cardview.widget.CardView
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.DataHolder.gamedataholder
import com.ajgames.app.GameListWindow
import com.ajgames.app.web.MeraGameDikhaWebView
import com.ajgames.app.R
import com.ajgames.app.RewardActivity
import com.romainpiel.shimmer.Shimmer
import com.romainpiel.shimmer.ShimmerTextView


class HomeRecyclerAdapter(

    private var context: Context,
    private var exampleList: List<gamedataholder>

) : RecyclerView.Adapter<HomeRecyclerAdapter.MyViewHolder>() {

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var marketsatus: ShimmerTextView
        var mainCardBG: CardView
        var discriptiontxt: TextView
        val shimmer = Shimmer()
        var opendate: TextView
        var closedate: TextView
        var statusText: TextView
        var Gamename: TextView
        var gameChartTV: ImageView
        var gamePlayTV: android.widget.Button
        var fullwindowclik: LinearLayout
        var timeRangeText: TextView
        var statusIcon: ImageView

        init {
            marketsatus = itemView.findViewById(R.id.recyc_marketstatustxt)
            mainCardBG = itemView.findViewById(R.id.mainCard)
            discriptiontxt = itemView.findViewById(R.id.recyc_scorecardtxt)
            Gamename = itemView.findViewById(R.id.recyc_gamenametxt)
            opendate = itemView.findViewById(R.id.recyc_opentimetxt)
            closedate = itemView.findViewById(R.id.recyc_close_time_txt)
            statusText = itemView.findViewById(R.id.market_status_text)
            fullwindowclik = itemView.findViewById(R.id.homerecycle_mainlayout)
            gameChartTV = itemView.findViewById(R.id.gameChartTV)
            gamePlayTV = itemView.findViewById(R.id.gamePlayTV)
            timeRangeText = itemView.findViewById(R.id.time_range_text)
            statusIcon = itemView.findViewById(R.id.status_icon)
        }

    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.recycler_home_single_item,
                parent,
                false
            )
        )
    }

    @RequiresApi(Build.VERSION_CODES.M)
    @SuppressLint("SetTextI18n", "ResourceAsColor")
    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {

        holder.setIsRecyclable(false)
        val currentItem = exampleList[position]
        
        // Set game data
        holder.discriptiontxt.text = currentItem.scorecard
        holder.Gamename.text = currentItem.gamename
        holder.timeRangeText.text = "${currentItem.opentime} - ${currentItem.closetime}"
        holder.opendate.text = "Open Time: ${currentItem.opentime}"
        holder.closedate.text = "Close Time: ${currentItem.closetime}"
        
        // Handle market status
        if (currentItem.marketstate.equals("1")) {
            // Market Open
            holder.statusText.text = "Open"
            holder.statusText.setBackgroundResource(R.drawable.status_badge_open)
            holder.gamePlayTV.visibility = View.VISIBLE
            holder.statusIcon.setImageResource(R.drawable.play_icon)
        } else {
            // Market Closed
            holder.statusText.text = "Closed for Today"
            holder.statusText.setBackgroundResource(R.drawable.status_badge_closed)
            holder.gamePlayTV.visibility = View.GONE
            holder.statusIcon.setImageResource(R.drawable.close_icon)
        }

        holder.fullwindowclik.setOnClickListener {
            // Handle card click if needed
        }

        holder.gamePlayTV.setOnClickListener {
            if (currentItem.betting_status == "0") {
                if (currentItem.marketstate.equals("1")) {
                    val intent = Intent(context, RewardActivity::class.java)
                    intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
                    context.startActivity(intent)
                } else {
                    Toast.makeText(context, "Try next day", Toast.LENGTH_SHORT).show()
                }
            } else {
                if (currentItem.marketstate.equals("1")) {
                    val intent = Intent(context, GameListWindow::class.java)
                    intent.putExtra("game_id", currentItem.game_id)
                    intent.putExtra("game_name", currentItem.gamename)
                    intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
                    context.startActivity(intent)
                } else {
                    val vibrateservice =
                        context.getSystemService(Context.VIBRATOR_SERVICE) as Vibrator
                    vibrateservice.vibrate(500)
                }
            }
        }

        holder.gameChartTV.setOnClickListener {
            val intent = Intent(context, MeraGameDikhaWebView::class.java)
            intent.putExtra("web_url", currentItem.weburl)
            intent.putExtra("status", true)
            intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK
            context.startActivity(intent)
        }

    }

    override fun getItemCount(): Int {
        return exampleList.size
    }

}

