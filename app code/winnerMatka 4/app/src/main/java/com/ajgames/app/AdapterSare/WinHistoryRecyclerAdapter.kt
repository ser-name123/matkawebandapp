package com.ajgames.app.AdapterSare

import android.annotation.SuppressLint
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.LinearLayout
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R
import com.ajgames.app.DataHolder.WinHistoryHolder


class WinHistoryRecyclerAdapter(
    private var exampleList: List<WinHistoryHolder>,
    private var showhidesession: Boolean

) : RecyclerView.Adapter<WinHistoryRecyclerAdapter.MyViewHolder>() {

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var winamount: TextView
        var transaction_type: TextView
        var transaction_note: TextView
        var amount_status: TextView
        var wining_date: TextView
        var tx_request_number: TextView
        var digitStrip: LinearLayout?
        var winDigit: TextView?
        var winBidAmt: TextView?

        init {
            winamount = itemView.findViewById(R.id.sing_win_points)
            transaction_type = itemView.findViewById(R.id.sing_win_sessionstatus)
            transaction_note = itemView.findViewById(R.id.sing_win_title)
            amount_status = itemView.findViewById(R.id.sing_win_title)
            wining_date = itemView.findViewById(R.id.sing_win_datetime)
            tx_request_number = itemView.findViewById(R.id.sing_win_bidid)
            digitStrip = itemView.findViewById(R.id.sing_win_digit_strip)
            winDigit = itemView.findViewById(R.id.sing_win_digit)
            winBidAmt = itemView.findViewById(R.id.sing_win_bid_amt)
        }

    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.single_win_history,
                parent,
                false
            )
        )
    }

    @SuppressLint("SetTextI18n")
    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {
        val currentItem = exampleList[position]
        holder.transaction_note.text = currentItem.gamename + " (${currentItem.pana_type})"
        holder.winamount.text = "+\u20B9 " + currentItem.winamount
        holder.tx_request_number.text = "Id: " + currentItem.tx_request_number
        holder.wining_date.text = currentItem.wining_date
        if (showhidesession && currentItem.sessiontype.isNotEmpty()) {
            holder.transaction_type.visibility = View.VISIBLE
            holder.transaction_type.text = "Session: " + currentItem.sessiontype
        } else {
            holder.transaction_type.visibility = View.GONE
        }

        // Show exact winning digit(s) + bid amount
        val d1 = currentItem.digits.trim()
        val d2 = currentItem.closedigits.trim()
        val bidPts = currentItem.bid_points.trim()

        val digitLabel = when {
            currentItem.pana_type.equals("Half Sangam", ignoreCase = true) && d1.isNotEmpty() -> {
                if (currentItem.sessiontype.equals("Open", ignoreCase = true)) {
                    "Open Digit: $d1  •  Close Pana: $d2"
                } else {
                    "Open Pana: $d2  •  Close Digit: $d1"
                }
            }
            d1.isNotEmpty() && d2.isNotEmpty() -> "Open: $d1  •  Close: $d2"
            d1.isNotEmpty() -> {
                val sessLbl = if (currentItem.sessiontype.isNotEmpty()) "${currentItem.sessiontype} " else ""
                "Winning ${sessLbl}Digit: $d1"
            }
            else -> ""
        }

        if (digitLabel.isNotEmpty() || bidPts.isNotEmpty()) {
            holder.digitStrip?.visibility = View.VISIBLE
            holder.winDigit?.text = digitLabel
            if (bidPts.isNotEmpty()) {
                holder.winBidAmt?.visibility = View.VISIBLE
                holder.winBidAmt?.text = "Bid: \u20B9 $bidPts"
            } else {
                holder.winBidAmt?.visibility = View.GONE
            }
        } else {
            holder.digitStrip?.visibility = View.GONE
        }
    }

    override fun getItemCount(): Int {
        return exampleList.size
    }
}
