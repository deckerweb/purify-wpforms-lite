<?php
/** Host-owned translation adapter. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
defined( 'ABSPATH' ) || exit;
/** @param string $source Fixed English component message. @return string Host-localized message. */
return static function ( string $source ): string {
 return match ( $source ) {
  "Check previous result" => __( "Check previous result", "purify-wpforms-lite" ),
  "Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id." => __( "Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id.", "purify-wpforms-lite" ),
  "Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically." => __( "Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically.", "purify-wpforms-lite" ),
  "Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt." => __( "Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt.", "purify-wpforms-lite" ),
  "Too many proposals. Please wait before creating another." => __( "Too many proposals. Please wait before creating another.", "purify-wpforms-lite" ),
  "This operation is not permitted for the current account and website." => __( "This operation is not permitted for the current account and website.", "purify-wpforms-lite" ),
  "The request contains invalid values." => __( "The request contains invalid values.", "purify-wpforms-lite" ),
  "The operation could not be completed." => __( "The operation could not be completed.", "purify-wpforms-lite" ),
  "The operation returned an invalid result." => __( "The operation returned an invalid result.", "purify-wpforms-lite" ),
  "The proposed change could not be stored." => __( "The proposed change could not be stored.", "purify-wpforms-lite" ),
  "The state changed. Create and review a new proposal." => __( "The state changed. Create and review a new proposal.", "purify-wpforms-lite" ),
  "The confirmation is missing, expired or already used." => __( "The confirmation is missing, expired or already used.", "purify-wpforms-lite" ),
  "The outcome is uncertain. Do not repeat the change without checking its result." => __( "The outcome is uncertain. Do not repeat the change without checking its result.", "purify-wpforms-lite" ),
  "Review proposed change" => __( "Review proposed change", "purify-wpforms-lite" ),
  "Review the exact changes below. Confirmation permits this proposal once and does not execute it." => __( "Review the exact changes below. Confirmation permits this proposal once and does not execute it.", "purify-wpforms-lite" ),
  "I approve exactly this proposed change." => __( "I approve exactly this proposed change.", "purify-wpforms-lite" ),
  "Confirm proposal" => __( "Confirm proposal", "purify-wpforms-lite" ),
  "Cancel proposal" => __( "Cancel proposal", "purify-wpforms-lite" ),
  "The proposal is confirmed. It has not been applied." => __( "The proposal is confirmed. It has not been applied.", "purify-wpforms-lite" ),
  "The proposal was cancelled. Nothing was applied." => __( "The proposal was cancelled. Nothing was applied.", "purify-wpforms-lite" ),
  "Setting" => __( "Setting", "purify-wpforms-lite" ),
  "Before" => __( "Before", "purify-wpforms-lite" ),
  "After" => __( "After", "purify-wpforms-lite" ),
  "Effects" => __( "Effects", "purify-wpforms-lite" ),
  "Please note" => __( "Please note", "purify-wpforms-lite" ),
  "Website" => __( "Website", "purify-wpforms-lite" ),
  "Valid until" => __( "Valid until", "purify-wpforms-lite" ),
  "Apply confirmed change" => __( "Apply confirmed change", "purify-wpforms-lite" ),
  default => $source,
 };
};
