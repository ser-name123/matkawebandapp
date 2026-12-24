package com.ajgames.app.AdapterSare

import android.content.Context
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ImageView
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R

class GameRateGridAdapter(
    private val context: Context,
    private val gameNames: Array<String>,
    private val gameRates: Array<String>
) : RecyclerView.Adapter<GameRateGridAdapter.GameRateViewHolder>() {

    // Map game names to icon resources
    private val iconMap = mapOf(
        "Single Digit" to R.drawable.ic_single_digit,
        "Jodi Digit" to R.drawable.ic_jodi_digit,
        "Single Panna" to R.drawable.ic_single_panna,
        "Double Panna" to R.drawable.ic_double_panna,
        "Tripple Panna" to R.drawable.ic_triple_panna,
        "Half Sangam" to R.drawable.ic_half_sangam,
        "Full Sangam" to R.drawable.ic_full_sangam
    )

    class GameRateViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        val icon: ImageView = itemView.findViewById(R.id.game_rate_icon)
        val name: TextView = itemView.findViewById(R.id.game_rate_name)
        val rate: TextView = itemView.findViewById(R.id.game_rate_value)
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): GameRateViewHolder {
        val view = LayoutInflater.from(context).inflate(
            R.layout.item_game_rate_grid,
            parent,
            false
        )
        return GameRateViewHolder(view)
    }

    override fun onBindViewHolder(holder: GameRateViewHolder, position: Int) {
        val gameName = gameNames[position]
        val gameRate = gameRates[position]

        holder.name.text = gameName
        holder.rate.text = gameRate

        // Set icon based on game name
        val iconRes = iconMap[gameName] ?: R.drawable.ic_single_digit
        holder.icon.setImageResource(iconRes)
    }

    override fun getItemCount(): Int {
        return gameNames.size
    }
}
