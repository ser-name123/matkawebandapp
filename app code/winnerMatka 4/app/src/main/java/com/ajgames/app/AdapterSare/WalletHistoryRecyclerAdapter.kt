package com.ajgames.app.AdapterSare

import android.annotation.SuppressLint
import android.content.Context
import android.content.res.ColorStateList
import android.graphics.Color
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ImageView
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R
import com.ajgames.app.DataHolder.Wallethistorydataholder


class WalletHistoryRecyclerAdapter(
    private var context: Context,
    private var exampleList: List<Wallethistorydataholder>

) : RecyclerView.Adapter<WalletHistoryRecyclerAdapter.MyViewHolder>() {

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var paymentto: TextView
        var trans_note: TextView
        var amount: TextView
        var insert_date: TextView
        var senderimage: ImageView
        var statusBadge: TextView?

        init {
            paymentto = itemView.findViewById(R.id.sendto)
            trans_note = itemView.findViewById(R.id.amtdiscription)
            amount = itemView.findViewById(R.id.payemt_amount)
            insert_date = itemView.findViewById(R.id.datetimetxt)
            senderimage = itemView.findViewById(R.id.senderimage)
            statusBadge = itemView.findViewById(R.id.status_badge)
        }
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.payment_design,
                parent,
                false
            )
        )
    }

    @SuppressLint("NewApi")
    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {
        val currentItem = exampleList[position]

        holder.paymentto.visibility = View.VISIBLE
        holder.insert_date.text = currentItem.insert_date

        val note = currentItem.transaction_note.trim()
        if (note.isEmpty()) {
            holder.trans_note.visibility = View.GONE
        } else {
            holder.trans_note.visibility = View.VISIBLE
            holder.trans_note.text = note
        }

        val amountText = currentItem.transfer_amount.trim()
        val isPending = currentItem.amount_status == "0" || note.contains("Pending", ignoreCase = true)

        if (isPending) {
            // Pending deposit (not yet approved by Admin) -> Amber / Orange theme (NOT green)
            val amberColor = Color.parseColor("#D97706")
            holder.paymentto.text = "Deposit Request"
            holder.amount.text = "\u20B9 $amountText"
            holder.amount.setTextColor(amberColor)

            holder.senderimage.setBackgroundResource(R.drawable.bg_circle_pending)
            holder.senderimage.setImageResource(R.drawable.ic_pending_24)
            holder.senderimage.imageTintList = ColorStateList.valueOf(amberColor)

            holder.trans_note.setTextColor(Color.parseColor("#92400E"))
            holder.statusBadge?.visibility = View.VISIBLE
            holder.statusBadge?.text = "PENDING"
        } else if (currentItem.transaction_type == "1") {
            // Approved Deposit (credit) -> Green
            holder.paymentto.text = context.getString(R.string.deposits)
            holder.amount.text = "+\u20B9 $amountText"
            holder.amount.setTextColor(context.getColor(R.color.green))

            holder.senderimage.setBackgroundResource(R.drawable.bg_circle_success)
            holder.senderimage.setImageResource(R.drawable.ic_arrow_up_24)
            holder.senderimage.imageTintList =
                ColorStateList.valueOf(context.getColor(R.color.green))

            holder.trans_note.setTextColor(Color.parseColor("#475569"))
            holder.statusBadge?.visibility = View.GONE
        } else {
            // Withdrawal / Bid (debit) -> Red
            holder.paymentto.text = context.getString(R.string.withdrawal)
            holder.amount.text = "-\u20B9 $amountText"
            holder.amount.setTextColor(context.getColor(R.color.color_FF2204))

            holder.senderimage.setBackgroundResource(R.drawable.bg_circle_danger)
            holder.senderimage.setImageResource(R.drawable.ic_arrow_down_24)
            holder.senderimage.imageTintList =
                ColorStateList.valueOf(context.getColor(R.color.color_FF2204))

            holder.trans_note.setTextColor(Color.parseColor("#475569"))
            holder.statusBadge?.visibility = View.GONE
        }

        // If backend flags a failed transaction, force red amount
        if (currentItem.amount_status == "2") {
            holder.amount.setTextColor(Color.RED)
        }
    }

    override fun getItemCount(): Int {
        return exampleList.size
    }

}
