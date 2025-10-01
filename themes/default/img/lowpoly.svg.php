<?php
class onrColor {

    private $_hex;
    private $_hsl;
    private $_rgb;

    /**
     * Auto darkens/lightens by 10% for sexily-subtle gradients.
     * Set this to FALSE to adjust automatic shade to be between given color
     * and black (for darken) or white (for lighten)
     */
    const DEFAULT_ADJUST = 10;

    /**
     * Instantiates the class with a HEX value
     * @param string $hex
     * @throws Exception "Bad color format"
     */
    function __construct( $hex ) {
        // Strip # sign is present
        $color = str_replace("#", "", $hex);

        // Make sure it's 6 digits
        if( strlen($color) === 3 ) {
            $color = $color[0].$color[0].$color[1].$color[1].$color[2].$color[2];
        } else if( strlen($color) != 6 ) {
            throw new Exception("HEX color needs to be 6 or 3 digits long");
        }

        $this->_hsl = self::hexToHsl( $color );
        $this->_hex = $color;
        $this->_rgb = self::hexToRgb( $color );
    }

    // ====================
    // = Public Interface =
    // ====================

    /**
     * Given a HEX string returns a HSL array equivalent.
     * @param string $color
     * @return array HSL associative array
     */
    public static function hexToHsl( $color ){

        // Sanity check
        $color = self::_checkHex($color);

        // Convert HEX to DEC
        $R = hexdec($color[0].$color[1]);
        $G = hexdec($color[2].$color[3]);
        $B = hexdec($color[4].$color[5]);

        $HSL = array();

        $var_R = ($R / 255);
        $var_G = ($G / 255);
        $var_B = ($B / 255);

        $var_Min = min($var_R, $var_G, $var_B);
        $var_Max = max($var_R, $var_G, $var_B);
        $del_Max = $var_Max - $var_Min;

        $L = ($var_Max + $var_Min)/2;

        if ($del_Max == 0)
        {
            $H = 0;
            $S = 0;
        }
        else
        {
            if ( $L < 0.5 ) $S = $del_Max / ( $var_Max + $var_Min );
            else            $S = $del_Max / ( 2 - $var_Max - $var_Min );

            $del_R = ( ( ( $var_Max - $var_R ) / 6 ) + ( $del_Max / 2 ) ) / $del_Max;
            $del_G = ( ( ( $var_Max - $var_G ) / 6 ) + ( $del_Max / 2 ) ) / $del_Max;
            $del_B = ( ( ( $var_Max - $var_B ) / 6 ) + ( $del_Max / 2 ) ) / $del_Max;

            if      ($var_R == $var_Max) $H = $del_B - $del_G;
            else if ($var_G == $var_Max) $H = ( 1 / 3 ) + $del_R - $del_B;
            else if ($var_B == $var_Max) $H = ( 2 / 3 ) + $del_G - $del_R;

            if ($H<0) $H++;
            if ($H>1) $H--;
        }

        $HSL['H'] = ($H*360);
        $HSL['S'] = $S;
        $HSL['L'] = $L;

        return $HSL;
    }

    /**
     *  Given a HSL associative array returns the equivalent HEX string
     * @param array $hsl
     * @return string HEX string
     * @throws Exception "Bad HSL Array"
     */
    public static function hslToHex( $hsl = array() ){
         // Make sure it's HSL
        if(empty($hsl) || !isset($hsl["H"]) || !isset($hsl["S"]) || !isset($hsl["L"]) ) {
            throw new Exception("Param was not an HSL array");
        }

        list($H,$S,$L) = array( $hsl['H']/360,$hsl['S'],$hsl['L'] );

        if( $S == 0 ) {
            $r = $L * 255;
            $g = $L * 255;
            $b = $L * 255;
        } else {

            if($L<0.5) {
                $var_2 = $L*(1+$S);
            } else {
                $var_2 = ($L+$S) - ($S*$L);
            }

            $var_1 = 2 * $L - $var_2;

            $r = round(255 * self::_huetorgb( $var_1, $var_2, $H + (1/3) ));
            $g = round(255 * self::_huetorgb( $var_1, $var_2, $H ));
            $b = round(255 * self::_huetorgb( $var_1, $var_2, $H - (1/3) ));

        }

        // Convert to hex
        $r = dechex($r);
        $g = dechex($g);
        $b = dechex($b);

        // Make sure we get 2 digits for decimals
        $r = (strlen("".$r)===1) ? "0".$r:$r;
        $g = (strlen("".$g)===1) ? "0".$g:$g;
        $b = (strlen("".$b)===1) ? "0".$b:$b;

        return $r.$g.$b;
    }


    /**
     * Given a HEX string returns a RGB array equivalent.
     * @param string $color
     * @return array RGB associative array
     */
    public static function hexToRgb( $color ){

        // Sanity check
        $color = self::_checkHex($color);

        // Convert HEX to DEC
        $R = hexdec($color[0].$color[1]);
        $G = hexdec($color[2].$color[3]);
        $B = hexdec($color[4].$color[5]);

        $RGB['R'] = $R;
        $RGB['G'] = $G;
        $RGB['B'] = $B;

        return $RGB;
    }


    /**
     *  Given an RGB associative array returns the equivalent HEX string
     * @param array $rgb
     * @return string RGB string
     * @throws Exception "Bad RGB Array"
     */
    public static function rgbToHex( $rgb = array() ){
         // Make sure it's RGB
        if(empty($rgb) || !isset($rgb["R"]) || !isset($rgb["G"]) || !isset($rgb["B"]) ) {
            throw new Exception("Param was not an RGB array");
        }

        // https://github.com/mexitek/phpColors/issues/25#issuecomment-88354815
        // Convert RGB to HEX
        $hex[0] = str_pad(dechex($rgb['R']), 2, '0', STR_PAD_LEFT);
        $hex[1] = str_pad(dechex($rgb['G']), 2, '0', STR_PAD_LEFT);
        $hex[2] = str_pad(dechex($rgb['B']), 2, '0', STR_PAD_LEFT);

        return implode( '', $hex );

  }


    /**
     * Given a HEX value, returns a darker color. If no desired amount provided, then the color halfway between
     * given HEX and black will be returned.
     * @param int $amount
     * @return string Darker HEX value
     */
    public function darken( $amount = self::DEFAULT_ADJUST ){
        // Darken
        $darkerHSL = $this->_darken($this->_hsl, $amount);
        // Return as HEX
        return self::hslToHex($darkerHSL);
    }

    /**
     * Given a HEX value, returns a lighter color. If no desired amount provided, then the color halfway between
     * given HEX and white will be returned.
     * @param int $amount
     * @return string Lighter HEX value
     */
    public function lighten( $amount = self::DEFAULT_ADJUST ){
        // Lighten
        $lighterHSL = $this->_lighten($this->_hsl, $amount);
        // Return as HEX
        return self::hslToHex($lighterHSL);
    }

    /**
     * Given a HEX value, returns a mixed color. If no desired amount provided, then the color mixed by this ratio
     * @param string $hex2 Secondary HEX value to mix with
     * @param int $amount = -100..0..+100
     * @return string mixed HEX value
     */
    public function mix($hex2, $amount = 0){
        $rgb2 = self::hexToRgb($hex2);
        $mixed = $this->_mix($this->_rgb, $rgb2, $amount);
        // Return as HEX
        return self::rgbToHex($mixed);
    }

    /**
     * Creates an array with two shades that can be used to make a gradient
     * @param int $amount Optional percentage amount you want your contrast color
     * @return array An array with a 'light' and 'dark' index
     */
    public function makeGradient( $amount = self::DEFAULT_ADJUST ) {
        // Decide which color needs to be made
        if( $this->isLight() ) {
            $lightColor = $this->_hex;
            $darkColor = $this->darken($amount);
        } else {
            $lightColor = $this->lighten($amount);
            $darkColor = $this->_hex;
        }

        // Return our gradient array
        return array( "light" => $lightColor, "dark" => $darkColor );
    }


    /**
     * Returns whether or not given color is considered "light"
     * @param string|Boolean $color
     * @param int $lighterThan
     * @return boolean
     */
    public function isLight( $color = FALSE, $lighterThan = 180 ){
        // Get our color
        $color = ($color) ? $color : $this->_hex;

        // Calculate straight from rbg
        $r = hexdec($color[0].$color[1]);
        $g = hexdec($color[2].$color[3]);
        $b = hexdec($color[4].$color[5]);

        return (( $r*299 + $g*587 + $b*114 )/1000 > $lighterThan);
    }

    /**
     * Returns whether or not a given color is considered "dark"
     * @param string|Boolean $color
     * @param int $darkerThan
     * @return boolean
     */
    public function isDark( $color = FALSE, $darkerThan = 130 ){
        // Get our color
        $color = ($color) ? $color:$this->_hex;

        // Calculate straight from rbg
        $r = hexdec($color[0].$color[1]);
        $g = hexdec($color[2].$color[3]);
        $b = hexdec($color[4].$color[5]);

        return (( $r*299 + $g*587 + $b*114 )/1000 <= $darkerThan);
    }

    /**
     * Returns the complimentary color
     * @return string Complementary hex color
     *
     */
    public function complementary() {
        // Get our HSL
        $hsl = $this->_hsl;

        // Adjust Hue 180 degrees
        $hsl['H'] += ($hsl['H']>180) ? -180:180;

        // Return the new value in HEX
        return self::hslToHex($hsl);
    }
    
    /**
     * Returns your color's HSL array
     */
    public function getHsl() {
        return $this->_hsl;
    }
    /**
     * Returns your original color
     */
    public function getHex() {
        return $this->_hex;
    }
    /**
     * Returns your color's RGB array
     */
    public function getRgb() {
        return $this->_rgb;
    }
    
    /**
     * Returns the cross browser CSS3 gradient
     * @param int $amount Optional: percentage amount to light/darken the gradient
     * @param boolean $vintageBrowsers Optional: include vendor prefixes for browsers that almost died out already
     * @param string $prefix Optional: prefix for every lines
     * @param string $suffix Optional: suffix for every lines
     * @link  http://caniuse.com/css-gradients Resource for the browser support
     * @return string CSS3 gradient for chrome, safari, firefox, opera and IE10
     */
    public function getCssGradient( $amount = self::DEFAULT_ADJUST, $vintageBrowsers = FALSE, $suffix = "" , $prefix = "" ) {

        // Get the recommended gradient
        $g = $this->makeGradient($amount);

        $css = "";
        /* fallback/image non-cover color */
        $css .= "{$prefix}background-color: #".$this->_hex.";{$suffix}";

        /* IE Browsers */
        $css .= "{$prefix}filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#".$g['light']."', endColorstr='#".$g['dark']."');{$suffix}";

        /* Safari 4+, Chrome 1-9 */
        if ( $vintageBrowsers ) {
            $css .= "{$prefix}background-image: -webkit-gradient(linear, 0% 0%, 0% 100%, from(#".$g['light']."), to(#".$g['dark']."));{$suffix}";
        }

        /* Safari 5.1+, Mobile Safari, Chrome 10+ */
        $css .= "{$prefix}background-image: -webkit-linear-gradient(top, #".$g['light'].", #".$g['dark'].");{$suffix}";

        /* Firefox 3.6+ */
        if ( $vintageBrowsers ) {
            $css .= "{$prefix}background-image: -moz-linear-gradient(top, #".$g['light'].", #".$g['dark'].");{$suffix}";
        }

        /* Opera 11.10+ */
        if ( $vintageBrowsers ) {
            $css .= "{$prefix}background-image: -o-linear-gradient(top, #".$g['light'].", #".$g['dark'].");{$suffix}";
        }

        /* Unprefixed version (standards): FF 16+, IE10+, Chrome 26+, Safari 7+, Opera 12.1+ */
        $css .= "{$prefix}background-image: linear-gradient(to bottom, #".$g['light'].", #".$g['dark'].");{$suffix}";

        // Return our CSS
        return $css;
    }

    // ===========================
    // = Private Functions Below =
    // ===========================


    /**
     * Darkens a given HSL array
     * @param array $hsl
     * @param int $amount
     * @return array $hsl
     */
    private function _darken( $hsl, $amount = self::DEFAULT_ADJUST){
        // Check if we were provided a number
        if( $amount ) {
            $hsl['L'] = ($hsl['L'] * 100) - $amount;
            $hsl['L'] = ($hsl['L'] < 0) ? 0:$hsl['L']/100;
        } else {
            // We need to find out how much to darken
            $hsl['L'] = $hsl['L']/2 ;
        }

        return $hsl;
    }

    /**
     * Lightens a given HSL array
     * @param array $hsl
     * @param int $amount
     * @return array $hsl
     */
    private function _lighten( $hsl, $amount = self::DEFAULT_ADJUST){
        // Check if we were provided a number
        if( $amount ) {
            $hsl['L'] = ($hsl['L'] * 100) + $amount;
            $hsl['L'] = ($hsl['L'] > 100) ? 1:$hsl['L']/100;
        } else {
            // We need to find out how much to lighten
            $hsl['L'] += (1-$hsl['L'])/2;
        }

        return $hsl;
    }

    /**
     * Mix 2 rgb colors and return an rgb color
     * @param array $rgb1
     * @param array $rgb2
     * @param int $amount ranged -100..0..+100
     * @return array $rgb
     *
     * 	ported from http://phpxref.pagelines.com/nav.html?includes/class.colors.php.source.html
     */
    private function _mix($rgb1, $rgb2, $amount = 0) {

         $r1 = ($amount + 100) / 100;
         $r2 = 2 - $r1;

         $rmix = (($rgb1['R'] * $r1) + ($rgb2['R'] * $r2)) / 2;
         $gmix = (($rgb1['G'] * $r1) + ($rgb2['G'] * $r2)) / 2;
         $bmix = (($rgb1['B'] * $r1) + ($rgb2['B'] * $r2)) / 2;

         return array('R' => $rmix, 'G' => $gmix, 'B' => $bmix);
     }

    /**
     * Given a Hue, returns corresponding RGB value
     * @param int $v1
     * @param int $v2
     * @param int $vH
     * @return int
     */
    private static function _huetorgb( $v1,$v2,$vH ) {
        if( $vH < 0 ) {
            $vH += 1;
        }

        if( $vH > 1 ) {
            $vH -= 1;
        }

        if( (6*$vH) < 1 ) {
               return ($v1 + ($v2 - $v1) * 6 * $vH);
        }

        if( (2*$vH) < 1 ) {
            return $v2;
        }

        if( (3*$vH) < 2 ) {
            return ($v1 + ($v2-$v1) * ( (2/3)-$vH ) * 6);
        }

        return $v1;

    }

    /**
     * You need to check if you were given a good hex string
     * @param string $hex
     * @return string Color
     * @throws Exception "Bad color format"
     */
    private static function _checkHex( $hex ) {
        // Strip # sign is present
        $color = str_replace("#", "", $hex);

        // Make sure it's 6 digits
        if( strlen($color) == 3 ) {
            $color = $color[0].$color[0].$color[1].$color[1].$color[2].$color[2];
        } else if( strlen($color) != 6 ) {
            throw new Exception("HEX color needs to be 6 or 3 digits long");
        }

        return $color;
    }
    
    /**
     * Converts object into its string representation
     * @return string Color
     */
    public function __toString() {
        return "#".$this->getHex();
    }

    public function __get($name)
    {
        switch (strtolower($name))
        {
            case 'red':
            case 'r':
                return $this->_rgb["R"];
            case 'green':
            case 'g':
                return $this->_rgb["G"];
            case 'blue':
            case 'b':
                return $this->_rgb["B"];
            case 'hue':
            case 'h':
                return $this->_hsl["H"];
            case 'saturation':
            case 's':
                return $this->_hsl["S"];
            case 'lightness':
            case 'l':
                return $this->_hsl["L"];
        }
    }

    public function __set($name, $value)
    {
        switch (strtolower($name))
        {
            case 'red':
            case 'r':
                $this->_rgb["R"] = $value;
                $this->_hex = $this->rgbToHex($this->_rgb);
                $this->_hsl = $this->hexToHsl($this->_hex);
                break;
            case 'green':
            case 'g':
                $this->_rgb["G"] = $value;
                $this->_hex = $this->rgbToHex($this->_rgb);
                $this->_hsl = $this->hexToHsl($this->_hex);
                break;
            case 'blue':
            case 'b':
                $this->_rgb["B"] = $value;
                $this->_hex = $this->rgbToHex($this->_rgb);
                $this->_hsl = $this->hexToHsl($this->_hex);
                break;
            case 'hue':
            case 'h':
                $this->_hsl["H"] = $value;
                $this->_hex = $this->hslToHex($this->_hsl);
                $this->_rgb = $this->hexToRgb($this->_hex);
                break;
            case 'saturation':
            case 's':
                $this->_hsl["S"] = $value;
                $this->_hex = $this->hslToHex($this->_hsl);
                $this->_rgb = $this->hexToRgb($this->_hex);
                break;
            case 'lightness':
            case 'light':
            case 'l':
                $this->_hsl["L"] = $value;
                $this->_hex = $this->hslToHex($this->_hsl);
                $this->_rgb = $this->hexToRgb($this->_hex);
                break;
        }
    }
}

function adjustBrightness($hex, $steps) {
    // Steps should be between -255 and 255. Negative = darker, positive = lighter
    $steps = max(-255, min(255, $steps));

    // Normalize into a six character long hex string
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) == 3) {
        $hex = str_repeat(substr($hex,0,1), 2).str_repeat(substr($hex,1,1), 2).str_repeat(substr($hex,2,1), 2);
    }

    // Split into three parts: R, G and B
    $color_parts = str_split($hex, 2);
    $return = '#';

    foreach ($color_parts as $color) {
        $color   = hexdec($color); // Convert to decimal
        $color   = max(0,min(255,$color + $steps)); // Adjust color
        $return .= str_pad(dechex($color), 2, '0', STR_PAD_LEFT); // Make two char hex code
    }

    return $return;
}

/*
$settings_color = '#ff3300';
$color = new onrColor($settings_color);
$color_light = '#' . $color -> lighten(16);
$color_dark = '#' . $color -> darken(7);
*/

$c0 = '#8c45b5';
$c1 = '#863eb0';
$c2 = '#8139aa';
$c3 = '#7b35a4';
$c4 = '#752f9d';
$c5 = '#6f2b97';
$c6 = '#6a2691';
$c7 = '#64218a';
$c8 = '#5e1c84';
$c9 = '#59187e';
$c10 = '#531478';
$b = array($c0, $c1, $c2, $c3, $c4, $c5, $c6, $c7, $c8, $c9, $c10);

$coefficient = 3;

$settings_color = false;
if (isset($_GET['color']) && !empty($_GET['color']) && is_string($_GET['color'])) {
	$c = strip_tags($_GET['color']);
	$c = trim($c);
	$c = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
	$c = strtolower($c);
	if (strlen($c) == 6) { $settings_color = '#' . $c; }
	if ($settings_color == '#ffffff') { $settings_color = false; }
}

$a = array();
if (!empty($settings_color)) { 
	$a[0] = $settings_color;
	$color = new onrColor($settings_color);
	for ($i = 1; $i <= 10; $i++) {
		$a[$i] = '#' . $color -> darken($i);
		$a[$i] = adjustBrightness($a[$i], (0 - $i));
	}
	$c0 = $a[0];
	$c1 = $a[1];
	$c2 = $a[2];
	$c3 = $a[3];
	$c4 = $a[4];
	$c5 = $a[5];
	$c6 = $a[6];
	$c7 = $a[7];
	$c8 = $a[8];
	$c9 = $a[9];
	$c10 = $a[10];
}
/*
foreach ($b as $i => $v) {
	echo '<div style="margin:0;padding:12px;background:' . $v . ';color:#fff;">' . $v . '</div>';
}
echo '<br />';

foreach ($a as $i => $v) {
	echo '<div style="margin:0;padding:12px;background:' . $v . ';color:#fff;">' . $v . '</div>';
}
die();
*/

header('Access-Control-Allow-Origin: *');
header ('Content-type: image/svg+xml; charset=UTF-8', true);
?><svg id="visual" viewBox="0 0 900 600" width="900" height="600" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"><g stroke-width="1" stroke-linejoin="bevel"><path d="M424 316L405 382L516 417Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M516 417L488 276L424 316Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M405 382L518 461L516 417Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M488 276L461 220L424 316Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M405 382L394 498L518 461Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M637 394L598 278L516 417Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M516 417L598 278L488 276Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M488 276L598 278L461 220Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M461 220L384 235L424 316Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M293 301L289 384L405 382Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M405 382L289 384L394 498Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M632 466L637 394L516 417Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M293 301L405 382L424 316Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M384 235L293 301L424 316Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M516 600L632 466L518 461Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M518 461L632 466L516 417Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M632 466L667 431L637 394Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M669 266L630 232L598 278Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M669 266L598 278L637 394Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M598 278L630 232L461 220Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M632 466L667 467L667 431Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M630 600L667 467L632 466Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M818 392L669 266L637 394Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M718 184L669 266L807 219Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M394 498L516 600L518 461Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M319 600L400 600L394 498Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M394 498L400 600L516 600Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M630 232L474 119L461 220Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M461 220L474 119L384 235Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M282 163L234 230L293 301Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M167 298L214 364L293 301Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M293 301L214 364L289 384Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M289 384L275 536L394 498Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M191 470L275 536L289 384Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M282 163L293 301L384 235Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M379 69L282 163L384 235Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M275 536L319 600L394 498Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M516 600L630 600L632 466Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M61 434L191 470L214 364Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M214 364L191 470L289 384Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M275 536L196 600L319 600Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M669 266L718 184L630 232Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M630 232L613 82L474 119Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M818 392L637 394L667 431Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M474 119L379 69L384 235Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M431 0L379 69L474 119Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M125 207L167 298L234 230Z" fill="<?php echo $c1; ?>" stroke="<?php echo $c1; ?>"></path><path d="M234 230L167 298L293 301Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M714 127L613 82L630 232Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M630 600L703 600L667 467Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M831 472L818 392L667 431Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M379 69L299 77L282 163Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M282 163L224 98L234 230Z" fill="<?php echo $c1; ?>" stroke="<?php echo $c1; ?>"></path><path d="M718 184L714 127L630 232Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M831 472L667 431L667 467Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M718 184L837 106L714 127Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M88 505L196 600L191 470Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M191 470L196 600L275 536Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M299 77L224 98L282 163Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M835 310L807 219L669 266Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M522 0L474 119L613 82Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M522 0L431 0L474 119Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M379 69L296 0L299 77Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M299 77L296 0L224 98Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M818 392L835 310L669 266Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M637 0L522 0L613 82Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M765 600L831 472L667 467Z" fill="<?php echo $c1; ?>" stroke="<?php echo $c1; ?>"></path><path d="M818 392L900 365L835 310Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M703 600L765 600L667 467Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M224 98L125 207L234 230Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M167 298L74 328L214 364Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M125 207L74 328L167 298Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M667 0L637 0L613 82Z" fill="<?php echo $c9; ?>" stroke="<?php echo $c9; ?>"></path><path d="M667 0L613 82L714 127Z" fill="<?php echo $c0; ?>" stroke="<?php echo $c0; ?>"></path><path d="M431 0L296 0L379 69Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M224 98L84 95L125 207Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M61 434L88 505L191 470Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M782 0L667 0L714 127Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M74 328L61 434L214 364Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M900 469L818 392L831 472Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M900 469L900 365L818 392Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M835 310L900 311L807 219Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M900 365L900 311L835 310Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M807 219L837 106L718 184Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M900 600L900 469L831 472Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M900 188L837 106L807 219Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M900 311L900 188L807 219Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M0 600L66 600L88 505Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M88 505L66 600L196 600Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M296 0L174 0L224 98Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M0 223L0 301L74 328Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M174 0L84 95L224 98Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M74 328L0 401L61 434Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M0 301L0 401L74 328Z" fill="<?php echo $c6; ?>" stroke="<?php echo $c6; ?>"></path><path d="M61 434L0 460L88 505Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M0 223L74 328L125 207Z" fill="<?php echo $c5; ?>" stroke="<?php echo $c5; ?>"></path><path d="M900 72L782 0L837 106Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M837 106L782 0L714 127Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M0 401L0 460L61 434Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M765 600L900 600L831 472Z" fill="<?php echo $c4; ?>" stroke="<?php echo $c4; ?>"></path><path d="M84 95L0 223L125 207Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M900 188L900 72L837 106Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M0 460L0 600L88 505Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path><path d="M67 0L0 104L84 95Z" fill="<?php echo $c8; ?>" stroke="<?php echo $c8; ?>"></path><path d="M84 95L0 104L0 223Z" fill="<?php echo $c7; ?>" stroke="<?php echo $c7; ?>"></path><path d="M174 0L67 0L84 95Z" fill="<?php echo $c10; ?>" stroke="<?php echo $c10; ?>"></path><path d="M900 72L900 0L782 0Z" fill="<?php echo $c3; ?>" stroke="<?php echo $c3; ?>"></path><path d="M67 0L0 0L0 104Z" fill="<?php echo $c2; ?>" stroke="<?php echo $c2; ?>"></path></g></svg>