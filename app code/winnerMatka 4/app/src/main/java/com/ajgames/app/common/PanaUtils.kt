package com.ajgames.app.common

import android.content.Context
import android.widget.Toast

object PanaUtils {
    /**
     * Sorts a 3-digit Matka Panna into canonical ascending Matka order (1..9, then 0).
     * Examples: 518 -> 158, 051 -> 150, 001 -> 100, 807 -> 780, 022 -> 220.
     * Only returns the sorted value if it exists in [validList]; otherwise returns [raw].
     */
    fun normalizePana(context: Context, raw: String, validList: Collection<String>): String {
        val trimmed = raw.trim()
        if (trimmed.length != 3 || !trimmed.all { it.isDigit() }) {
            return trimmed
        }
        if (validList.contains(trimmed)) {
            return trimmed
        }
        val sorted = trimmed.toCharArray()
            .sortedBy { ch -> if (ch == '0') 10 else (ch - '0') }
            .joinToString("")
        if (validList.contains(sorted)) {
            Toast.makeText(context, "Auto-corrected Panna: $trimmed → $sorted", Toast.LENGTH_SHORT).show()
            return sorted
        }
        return trimmed
    }

    fun normalizePana(context: Context, raw: String, validArray: Array<String>): String {
        return normalizePana(context, raw, validArray.asList())
    }
}
