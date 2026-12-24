package com.ajgames.app.AdapterSare

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.R
import com.ajgames.app.common.NotificationActivity

class NotificationAdapter(
    private val notifications: List<NotificationActivity.NotificationItem>
) : RecyclerView.Adapter<NotificationAdapter.NotificationViewHolder>() {

    class NotificationViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        val title: TextView = itemView.findViewById(R.id.notification_title)
        val message: TextView = itemView.findViewById(R.id.notification_message)
        val date: TextView = itemView.findViewById(R.id.notification_date)
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): NotificationViewHolder {
        val view = LayoutInflater.from(parent.context)
            .inflate(R.layout.item_notification, parent, false)
        return NotificationViewHolder(view)
    }

    override fun onBindViewHolder(holder: NotificationViewHolder, position: Int) {
        val notification = notifications[position]
        holder.title.text = "Notification" // Static title based on response example
        holder.message.text = notification.msg
        holder.date.text = notification.insert_date
    }

    override fun getItemCount(): Int {
        return notifications.size
    }
}
