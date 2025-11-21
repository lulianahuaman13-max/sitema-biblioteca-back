<?php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Notification;

/**
 *
 * Notification
 *
*/

function sendNewNotification($user_id, $title, $dody, $link = null) {
	Notification::create([
		'user_id' => $user_id,
		'title' => $title,
		'description' => $dody,
		'link' => $link,
	]);
}

function sendNewNotificationAllUser($title, $dody, $link = null) {
	$users = User::where('state', 1)->get();
	foreach ($users as $item) {
		Notification::create([
			'user_id' => $item->id,
			'title' => $title,
			'description' => $dody,
			'link' => $link,
		]);
	}
}