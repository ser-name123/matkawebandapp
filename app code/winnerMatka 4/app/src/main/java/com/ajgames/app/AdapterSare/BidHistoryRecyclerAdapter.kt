package com.ajgames.app.AdapterSare

import android.annotation.SuppressLint
import android.graphics.Color
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.LinearLayout
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R
import com.ajgames.app.DataHolder.bidHistoryHolder


class BidHistoryRecyclerAdapter(
    private var exampleList: List<bidHistoryHolder>,
    private var showHidesession: Boolean
) :
    RecyclerView.Adapter<BidHistoryRecyclerAdapter.MyViewHolder>() {

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var game_name: TextView
        var bid_date: TextView
        var points: TextView
        var session_type: TextView
        var digitvalue: TextView
        var statusBadge: TextView?
        var resultStrip: LinearLayout?
        var resultNumber: TextView?
        var winAmount: TextView?

        init {
            game_name = itemView.findViewById(R.id.sing_win_title)
            bid_date = itemView.findViewById(R.id.sing_datetime)
            points = itemView.findViewById(R.id.sing_points)
            session_type = itemView.findViewById(R.id.sing_sessionstatus)
            digitvalue = itemView.findViewById(R.id.sing_digitvalue)
            statusBadge = itemView.findViewById(R.id.sing_bid_status)
            resultStrip = itemView.findViewById(R.id.sing_result_strip)
            resultNumber = itemView.findViewById(R.id.sing_result_number)
            winAmount = itemView.findViewById(R.id.sing_win_amount)
        }
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.single_bid_history,
                parent,
                false
            )
        )
    }

    @SuppressLint("SetTextI18n")
    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {
        val currentItem = exampleList[position]
        holder.game_name.text = "${currentItem.game_name} (${currentItem.pana})"
        holder.bid_date.text = currentItem.bid_date

        if (currentItem.pana == "Half Sangam") {
            if (currentItem.session_type == "Open") {
                holder.digitvalue.text =
                    "Open Digit: ${currentItem.openndigit}  Close Pana: ${currentItem.closedigit}"
            } else {
                holder.digitvalue.text =
                    "Open Pana: ${currentItem.closedigit}  Close Digit: ${currentItem.openndigit}"
            }
        } else if (currentItem.closedigit == "") {
            if (showHidesession) {
                val lbl = if (currentItem.session_type.equals("Close", ignoreCase = true)) "Close" else "Open"
                holder.digitvalue.text = "$lbl: ${currentItem.openndigit}"
            } else {
                holder.digitvalue.text = "Digit: ${currentItem.openndigit}"
            }
        } else {
            holder.digitvalue.text =
                "Open: ${currentItem.openndigit}  Close: ${currentItem.closedigit}"
        }
        holder.points.text = "Bid: \u20B9 " + currentItem.points
        if (showHidesession) {
            if (currentItem.session_type == "") {
                holder.session_type.visibility = View.GONE
            } else {
                holder.session_type.visibility = View.VISIBLE
                holder.session_type.text = "Session: " + currentItem.session_type
            }
        } else {
            holder.session_type.visibility = View.GONE
        }

        // Won / Lost / Pending badge & Result strip
        val status = currentItem.bid_status.trim()
        val resNum = currentItem.result_number.trim()
        val winAmt = currentItem.win_amount.trim()

        if (status.isNotEmpty()) {
            holder.statusBadge?.visibility = View.VISIBLE
            when {
                status.equals("Won", ignoreCase = true) -> {
                    holder.statusBadge?.text = "WON"
                    holder.statusBadge?.setBackgroundResource(R.drawable.bg_badge_won)
                    holder.statusBadge?.setTextColor(Color.parseColor("#15803D"))
                }
                status.equals("Lost", ignoreCase = true) -> {
                    holder.statusBadge?.text = "LOST"
                    holder.statusBadge?.setBackgroundResource(R.drawable.bg_badge_lost)
                    holder.statusBadge?.setTextColor(Color.parseColor("#DC2626"))
                }
                else -> {
                    holder.statusBadge?.text = "PENDING"
                    holder.statusBadge?.setBackgroundResource(R.drawable.bg_badge_pending)
                    holder.statusBadge?.setTextColor(Color.parseColor("#B45309"))
                }
            }
        } else {
            holder.statusBadge?.visibility = View.GONE
        }

        if (resNum.isNotEmpty() || winAmt.isNotEmpty()) {
            holder.resultStrip?.visibility = View.VISIBLE
            holder.resultNumber?.text = if (resNum.isNotEmpty()) "Result: $resNum" else ""
            if (status.equals("Won", ignoreCase = true) && winAmt.isNotEmpty()) {
                holder.resultStrip?.setBackgroundColor(Color.parseColor("#F0FDF4"))
                holder.winAmount?.visibility = View.VISIBLE
                holder.winAmount?.text = "Won +\u20B9 $winAmt"
                holder.winAmount?.setTextColor(Color.parseColor("#15803D"))
            } else if (status.equals("Lost", ignoreCase = true)) {
                holder.resultStrip?.setBackgroundColor(Color.parseColor("#FEF2F2"))
                holder.winAmount?.visibility = View.VISIBLE
                holder.winAmount?.text = "Not Won"
                holder.winAmount?.setTextColor(Color.parseColor("#DC2626"))
            } else {
                holder.resultStrip?.setBackgroundColor(Color.parseColor("#FFFBEB"))
                holder.winAmount?.visibility = View.GONE
            }
        } else {
            holder.resultStrip?.visibility = View.GONE
        }
    }

    override fun getItemCount(): Int {
        return exampleList.size
    }
}
