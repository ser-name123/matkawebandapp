package com.ajgames.app.AdapterSare

import android.annotation.SuppressLint
import android.content.Context
import android.graphics.Color
import android.os.Build
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.TextView
import androidx.annotation.RequiresApi
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R

import com.ajgames.app.DataHolder.AddFundHistoryDataholder

class AddFundHistoryAdapter(
    private var context: Context,
    private var exampleList: List<AddFundHistoryDataholder>

) : RecyclerView.Adapter<AddFundHistoryAdapter.MyViewHolder>() {

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var refrenseid: TextView = itemView.findViewById(R.id.single_addfund_refreno)
        var remark: TextView = itemView.findViewById(R.id.single_addfund_fundnote)
        var dispalydate: TextView = itemView.findViewById(R.id.single_addfund_date)
        var paymetstatus: TextView = itemView.findViewById(R.id.single_addfund_statustxt)
        var amountdisplay: TextView = itemView.findViewById(R.id.single_addfund_amount)
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.single_upi_payment_history,
                parent,
                false
            )
        )
    }

    @SuppressLint("SetTextI18n")
    @RequiresApi(Build.VERSION_CODES.M)
    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {
        holder.setIsRecyclable(false)
        val currentItem = exampleList[position]
        holder.refrenseid.text = currentItem.txn_id
        holder.amountdisplay.text = "\u20B9 " + currentItem.amount
        holder.dispalydate.text = currentItem.insert_date
        if (currentItem.fund_status == "1") {
            holder.remark.visibility = View.GONE
            holder.paymetstatus.setTextColor(context.getColor(R.color.green))
            if (currentItem.deposit_type == "1") {
                holder.paymetstatus.text = "Auto-Approved"
            } else {
                holder.paymetstatus.text = "Approved"
            }

        } else if (currentItem.fund_status == "0" || currentItem.fund_status.equals("Pending", ignoreCase = true)) {
            holder.remark.visibility = View.GONE

            if (currentItem.deposit_type == "1") {
                holder.paymetstatus.text = "Auto-Approved"
            } else {
                holder.paymetstatus.setTextColor(Color.parseColor("#D97706"))
                holder.paymetstatus.text = "Pending"
            }

        } else if (currentItem.fund_status == "2" || currentItem.fund_status.equals("Rejected", ignoreCase = true)) {
            holder.paymetstatus.setTextColor(Color.RED)
            holder.paymetstatus.text = "Rejected"
            holder.remark.text = currentItem.reject_remark
            holder.remark.visibility = View.VISIBLE

        }

    }

    override fun getItemCount(): Int {
        return exampleList.size
    }

}

