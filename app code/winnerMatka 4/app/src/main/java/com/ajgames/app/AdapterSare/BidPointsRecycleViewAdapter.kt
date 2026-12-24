package com.ajgames.app.AdapterSare

import android.content.Context
import android.graphics.Color
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.Button
import android.widget.ImageView
import android.widget.RadioButton
import android.widget.RadioGroup
import android.widget.TextView
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R


class BidPointsRecycleViewAdapter() :
    RecyclerView.Adapter<BidPointsRecycleViewAdapter.MyViewHolder>() {

    lateinit var context: Context
    lateinit var OpenDigit: MutableList<String>
    lateinit var Points: MutableList<String>
    lateinit var BidTypes: MutableList<String> // Track bid types (Open/Close)
    lateinit var sumbitbut: Button
    lateinit var wallbalance: TextView
    lateinit var radioGroup: RadioGroup
    var radiostate: Boolean = false

    constructor(
        context: Context,
        OpenDigit: MutableList<String>,
        Points: MutableList<String>,
        sumbitbut: Button,
        wallbalance: TextView,
        radioGroup: RadioGroup,
        radiostate: Boolean
    ) : this() {
        this.context = context
        this.OpenDigit = OpenDigit
        this.Points = Points
        this.sumbitbut = sumbitbut
        this.wallbalance = wallbalance
        this.radioGroup = radioGroup
        this.radiostate = radiostate
        // Initialize BidTypes list - will be populated by addBidType calls
        BidTypes = mutableListOf()

    }

    class MyViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        var opendigit: TextView
        var points: TextView
        var typeTag: TextView
        var closeitem: ImageView
        init {
            opendigit = itemView.findViewById(R.id.sing_bid_opendigit)
            points = itemView.findViewById(R.id.sing_bid_points)
            typeTag = itemView.findViewById(R.id.sing_bid_type_tag)
            closeitem = itemView.findViewById(R.id.sing_bid_close)

        }
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): MyViewHolder {
        return MyViewHolder(
            LayoutInflater.from(parent.context).inflate(
                R.layout.single_bid_points_table,
                parent,
                false
            )
        )
    }

    override fun onBindViewHolder(holder: MyViewHolder, position: Int) {
        val currentItem = OpenDigit[position]
        val currentPoints = Points[position]
        val bidType = if (position < BidTypes.size) BidTypes[position] else "Open"
        var castwallet: Int
        
        holder.opendigit.text = currentItem
        holder.points.text = currentPoints
        
        // Set points color based on bid type
        if (bidType.equals("Close", ignoreCase = true)) {
            holder.points.setTextColor(ContextCompat.getColor(context, R.color.red))
        } else {
            holder.points.setTextColor(ContextCompat.getColor(context, R.color.green))
        }
        
        // Set type tag
        holder.typeTag.text = bidType
        if (bidType.equals("Close", ignoreCase = true)) {
            holder.typeTag.setBackgroundResource(R.drawable.bg_type_tag_close)
        } else {
            holder.typeTag.setBackgroundResource(R.drawable.bg_type_tag_open)
        }
        
        holder.closeitem.setOnClickListener {
            val actualPosition = holder.adapterPosition
            if (actualPosition != RecyclerView.NO_POSITION) {
                OpenDigit.removeAt(actualPosition)
                Points.removeAt(actualPosition)
                if (actualPosition < BidTypes.size) {
                    BidTypes.removeAt(actualPosition)
                }
                val tempbalance = wallbalance.text.toString().replace("\u20B9 ", "")
                castwallet = tempbalance.toInt()
                castwallet = castwallet + (currentPoints.toInt())
                wallbalance.text = "\u20B9 " + castwallet.toString()

                if (itemCount == 0) {
                    sumbitbut.visibility = View.GONE
                    if (radiostate) {
                        (radioGroup.getChildAt(0) as RadioButton).isEnabled = true
                        (radioGroup.getChildAt(1) as RadioButton).isEnabled = true
                    } else {
                        (radioGroup.getChildAt(1) as RadioButton).isEnabled = true

                    }
                }
                notifyItemRemoved(actualPosition)
                notifyItemRangeChanged(actualPosition, itemCount)
            }
        }
        val countval = itemCount
        if (countval < 1) {
            sumbitbut.visibility = View.GONE
        } else {
            sumbitbut.visibility = View.VISIBLE
        }
    }
    
    fun addBidType(type: String) {
        BidTypes.add(type)
    }

    override fun getItemCount(): Int {
        return OpenDigit.size
    }

    fun clear() {
        val size: Int = OpenDigit.size
        OpenDigit.clear()
        notifyItemRangeRemoved(0, size)
        notifyDataSetChanged()
    }

}

