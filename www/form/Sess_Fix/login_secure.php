<?php
// --- Correction de la fixation de session ---
// 1) On NE prend JAMAIS un PHPSESSID fourni par l'utilisateur (GET/POST/URL).
//    On ignore volontairement $_GET['PHPSESSID'] : PHP gÃ©rera lui-mÃªme un ID
//    alÃ©atoire et imprÃ©visible pour chaque nouvelle session.

// 2) Configuration sÃ©curisÃ©e du cookie de session AVANT de dÃ©marrer la session
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST[\Ù\›˜[YI×HOOH	ØYZ[‰È	‰ˆ	ÔÔÕÉÜ\ÜÝÛÜ™	×HOOH	Ü\ÜÝÛÜ™	ÊHÂˆÙ\ÜÚ[Û—Ü™YÙ[™\˜]WÚY
YJNÂˆ	ÔÑTÔÒSÓ–È˜]][XØ]Y—HHYNÂˆXÚÈÛÛ›™^[Ûˆ°ê]\ÜÚYKˆH™YIÜ›Ùš[WÜÙXÝ\™Kœ	Ï[\ˆ]H›Ùš[ØOˆŽÂˆH[ÙHÈXÚÈ°âXÚXÈHÛÛ›™^[Û‹ˆŽÈBŸBÏ‚‚›Ü›HY]ÙHœÜÝ‚ˆX™[“›ÛH	Ý][\Ø]]\ˆÛX™[‚ˆ[œ]\OH^ˆ˜[YOH\Ù\›˜[YHˆ˜[YOH˜YZ[ˆœ‚ˆX™[“[ÝH\ÜÙHÛX™[‚ˆ[œ]\OHœ\ÜÝÛÜ™ˆ˜[YOHœ\ÜÝÛÜ™œ‚ˆ[œ]\OHœÝX›Z]ˆ˜[YOH”ÙHÛÛ›™XÝ\ˆ‚Ù›Ü›O‚