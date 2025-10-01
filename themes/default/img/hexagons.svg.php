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

function getSaturationPercent($R, $G, $B) {  // 0-255
	$Min = min($R, $G, $B);
	$Max = max($R, $G, $B);
	return $Max ? (($Max - $Min) / 255) : 0;
}

/* -- */

$b = array(
	'#c8cedf',
	'#b7bed1',
	'#949db3'
);

$s = array();

$c0 = $b[0];
$c1 = $b[1];
$c2 = $b[2];



$coefficient = 1.2;
$opacity = false;
$settings_color = false;
if (isset($_GET['color']) && !empty($_GET['color']) && is_string($_GET['color'])) {
	$c = strip_tags($_GET['color']);
	$c = trim($c);
	$c = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
	$c = strtolower($c);
	if (strlen($c) == 6) { $settings_color = '#' . $c; }
	if ($settings_color == '#ffffff') { $opacity = true; }
}


$a = array();
$o = 1;
if (!empty($settings_color)) { 
	$a[0] = $settings_color;
	if (!$opacity) { $color = new onrColor($settings_color); }
	for ($i = 1; $i <= sizeof($b); $i++) {
		if ($opacity) {
			$o = 1 - ($i / 100);
			$a[$i] = 'rgba(255,255,255,' . $o . ')';
		} else {
			$coeff1 = $coefficient * $i;
			$newColor = '#' . $color -> lighten($coeff1);
			$a[$i] = $newColor;
			if (isset($s[$i])) {
				if ($s[$i] != 0) { 
					$sat = onrColor::hexToHsl($newColor);
					if ($s[$i] == 1) {
						$sat['S'] = $sat['S'] - 0.05;
					} else {
						$sat['S'] = 1 - $sat['S'] / $s[$i];
						$sat['S'] = $sat['S'] - ($s[$i] * 0.05);
					}
					$a[$i] = '#' . onrColor::hslToHex($sat);
					$a[$i] = adjustBrightness($a[$i], ($s[$i] + 1) * 10);
				}
			}
		}
	}
	$c0 = $a[0];
	$c1 = $a[1];
	$c2 = $a[2];
}

$content = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 900 600" xml:space="preserve"><g opacity=".24"><defs><path id="a" opacity=".24" d="M0 0h900v600H0z"/></defs><clipPath id="b"><use xlink:href="#a" overflow="visible"/></clipPath><g clip-path="url(#b)"><path opacity=".19" fill="' . $c2 . '" d="M739.7 479.2h-51.3l-25.6-44.4 25.6-44.4h51.3l25.6 44.4z"/><path fill="' . $c0 . '" d="M821.5 402.5h-51.2l-25.7-44.4 25.7-44.4h51.2l25.6 44.4z"/><path opacity=".37" fill="' . $c0 . '" d="M131.3 158.2H80.1l-25.7-44.4 25.7-44.4h51.2l25.6 44.4zM242.2 199.2h-61.6l-30.7-53.3 30.7-53.3h61.6l30.7 53.3z"/><path opacity=".25" fill="' . $c0 . '" d="M153.2 229.2h-38.7l-19.3-33.5 19.3-33.5h38.7l19.3 33.5z"/><path opacity=".34" fill="' . $c1 . '" d="M208.7 343.7H179L164.2 318l14.8-25.7h29.7l14.8 25.7z"/><path opacity=".63" fill="' . $c1 . '" d="M580 338.8h-29.7l-14.8-25.7 14.8-25.7H580l14.8 25.7z"/><path opacity=".14" fill="' . $c0 . '" d="M366.9 244.5h-30.5l-15.2-26.4 15.2-26.4h30.5l15.2 26.4z"/><path opacity=".55" fill="' . $c0 . '" d="M720.4 266.4h-51.2L643.5 222l25.7-44.3h51.2L746 222z"/><path opacity=".76" fill="' . $c0 . '" d="M808.1 305.6h-51.3l-25.6-44.4 25.6-44.3h51.3l25.6 44.3z"/><path opacity=".25" fill="' . $c2 . '" d="M870 547.8h-79.1l-39.6-68.6 39.6-68.6H870l39.6 68.6z"/><path opacity=".2" fill="' . $c0 . '" d="M124.6 374.2H45.4L5.8 305.6l39.6-68.5h79.2l39.6 68.5z"/><path opacity=".37" fill="' . $c1 . '" d="M269.6 561.9H146.5L85 455.3l61.5-106.5h123.1l61.5 106.5z"/><path opacity=".1" fill="' . $c1 . '" d="M462.2 672.4h-123l-61.6-106.6 61.6-106.6h123l61.5 106.6zM269.6 784.2H146.5L85 677.6l61.5-106.5h123.1l61.5 106.5z"/><path opacity=".46" fill="' . $c0 . '" d="M360.8 147.9h-79.2l-39.5-68.5 39.5-68.6h79.2l39.6 68.6z"/><path opacity=".34" fill="' . $c0 . '" d="M828.2 208.7H749l-39.6-68.5L749 71.6h79.2l39.6 68.6zM939.6 366.7h-79.2l-39.6-68.6 39.6-68.5h79.2l39.6 68.5z"/><path fill="' . $c0 . '" d="M618 208.7h-40.7l-20.4-35.2 20.4-35.3H618l20.3 35.3z"/><path opacity=".65" fill="' . $c0 . '" d="M494.1 195.7h-74.6L382.1 131l37.4-64.6h74.6l37.4 64.6z"/><path opacity=".4" fill="' . $c0 . '" d="M579 127.7h-44.2l-22-38.2 22-38.3H579l22 38.3z"/><path opacity=".34" fill="' . $c2 . '" d="M723 369.6h-56.5l-28.2-48.9 28.2-48.9H723l28.3 48.9z"/></g></g><g opacity=".64"><defs><path id="c" opacity=".64" d="M0 0h900v600H0z"/></defs><clipPath id="d"><use xlink:href="#c" overflow="visible"/></clipPath><g clip-path="url(#d)"><g opacity=".5"><circle fill="' . $c0 . '" cx="268.1" cy="131.4" r="2.7"/><circle fill="' . $c0 . '" cx="316.3" cy="47" r="2.7"/><circle fill="' . $c0 . '" cx="267.2" cy="-37" r="2.7"/><circle fill="' . $c0 . '" cx="170" cy="-36.4" r="2.7"/><circle fill="' . $c0 . '" cx="121.9" cy="48" r="2.7"/><circle fill="' . $c0 . '" cx="170.9" cy="131.9" r="2.7"/><circle fill="' . $c0 . '" cx="239.5" cy="155" r="2.2"/><circle fill="' . $c0 . '" cx="279.2" cy="85.4" r="2.2"/><circle fill="' . $c0 . '" cx="238.8" cy="16.3" r="2.2"/><circle fill="' . $c0 . '" cx="158.7" cy="16.8" r="2.2"/><circle fill="' . $c0 . '" cx="119.1" cy="86.3" r="2.2"/><circle fill="' . $c0 . '" cx="159.5" cy="155.4" r="2.2"/><circle fill="' . $c0 . '" cx="317.4" cy="274.1" r="1.4"/><circle fill="' . $c0 . '" cx="341.5" cy="231.9" r="1.4"/><circle fill="' . $c0 . '" cx="317" cy="190" r="1.4"/><circle fill="' . $c0 . '" cx="268.4" cy="190.2" r="1.4"/><circle fill="' . $c0 . '" cx="244.4" cy="232.4" r="1.4"/><circle fill="' . $c0 . '" cx="268.9" cy="274.3" r="1.4"/><circle fill="' . $c0 . '" cx="-41.6" cy="216.1" r="1.9"/><circle fill="' . $c0 . '" cx="-7.3" cy="156" r="1.9"/><circle fill="' . $c0 . '" cx="-42.2" cy="96.4" r="1.9"/><circle fill="' . $c0 . '" cx="-111.4" cy="96.8" r="1.9"/><circle fill="' . $c0 . '" cx="-145.6" cy="156.8" r="1.9"/><circle fill="' . $c0 . '" cx="-110.7" cy="216.5" r="1.9"/><circle fill="' . $c0 . '" cx="385.5" cy="172.8" r="1.5"/><circle fill="' . $c0 . '" cx="411.8" cy="126.7" r="1.5"/><circle fill="' . $c0 . '" cx="385" cy="80.8" r="1.5"/><circle fill="' . $c0 . '" cx="331.9" cy="81.1" r="1.5"/><circle fill="' . $c0 . '" cx="305.6" cy="127.3" r="1.5"/><circle fill="' . $c0 . '" cx="332.4" cy="173.1" r="1.5"/><circle fill="' . $c0 . '" cx="163.6" cy="99.1" r="3.3"/><circle fill="' . $c0 . '" cx="184.9" cy="-18.3" r="3.3"/><circle fill="' . $c0 . '" cx="93.9" cy="-95.6" r="3.3"/><circle fill="' . $c0 . '" cx="-18.5" cy="-55.3" r="3.3"/><circle fill="' . $c0 . '" cx="-39.8" cy="62.1" r="3.3"/><circle fill="' . $c0 . '" cx="51.2" cy="139.3" r="3.3"/><circle fill="' . $c0 . '" cx="846.3" cy="116.6" r="3"/><circle fill="' . $c0 . '" cx="793.4" cy="209.4" r="3"/><circle fill="' . $c0 . '" cx="847.4" cy="301.6" r="3"/><circle fill="' . $c0 . '" cx="954.2" cy="301" r="3"/><circle fill="' . $c0 . '" cx="1007.1" cy="208.2" r="3"/><circle fill="' . $c0 . '" cx="953.2" cy="116" r="3"/><circle fill="' . $c0 . '" cx="866.3" cy="289.9" r="2.5"/><circle fill="' . $c0 . '" cx="821.8" cy="368" r="2.5"/><circle fill="' . $c0 . '" cx="867.2" cy="445.6" r="2.5"/><circle fill="' . $c0 . '" cx="957.1" cy="445.1" r="2.5"/><circle fill="' . $c0 . '" cx="1001.6" cy="367" r="2.5"/><circle fill="' . $c0 . '" cx="956.2" cy="289.4" r="2.5"/><circle fill="' . $c0 . '" cx="847.4" cy="318.4" r="2.2"/><circle fill="' . $c0 . '" cx="807.8" cy="387.9" r="2.2"/><circle fill="' . $c0 . '" cx="848.2" cy="456.9" r="2.2"/><circle fill="' . $c0 . '" cx="928.2" cy="456.5" r="2.2"/><circle fill="' . $c0 . '" cx="967.8" cy="387" r="2.2"/><circle fill="' . $c0 . '" cx="927.4" cy="317.9" r="2.2"/><circle fill="' . $c0 . '" cx="861.8" cy="439" r="1"/><circle fill="' . $c0 . '" cx="844.4" cy="469.4" r="1"/><circle fill="' . $c0 . '" cx="862.1" cy="499.7" r="1"/><circle fill="' . $c0 . '" cx="897.2" cy="499.5" r="1"/><circle fill="' . $c0 . '" cx="914.5" cy="469" r="1"/><circle fill="' . $c0 . '" cx="896.8" cy="438.8" r="1"/><circle fill="' . $c0 . '" cx="621.2" cy="239.2" r="2.5"/><circle fill="' . $c0 . '" cx="577.2" cy="316.4" r="2.5"/><circle fill="' . $c0 . '" cx="622.1" cy="393.2" r="2.5"/><circle fill="' . $c0 . '" cx="711" cy="392.7" r="2.5"/><circle fill="' . $c0 . '" cx="755" cy="315.4" r="2.5"/><circle fill="' . $c0 . '" cx="710.1" cy="238.7" r="2.5"/><circle fill="' . $c0 . '" cx="654" cy="113.2" r="3.8"/><circle fill="' . $c0 . '" cx="587.6" cy="229.7" r="3.8"/><circle fill="' . $c0 . '" cx="655.3" cy="345.5" r="3.8"/><circle fill="' . $c0 . '" cx="789.4" cy="344.8" r="3.8"/><circle fill="' . $c0 . '" cx="855.8" cy="228.2" r="3.8"/><circle fill="' . $c0 . '" cx="788.1" cy="112.5" r="3.8"/><circle fill="' . $c0 . '" cx="493.6" cy="129.4" r=".9"/><circle fill="' . $c0 . '" cx="477.8" cy="157.2" r=".9"/><circle fill="' . $c0 . '" cx="493.9" cy="184.7" r=".9"/><circle fill="' . $c0 . '" cx="525.8" cy="184.5" r=".9"/><circle fill="' . $c0 . '" cx="541.6" cy="156.8" r=".9"/><circle fill="' . $c0 . '" cx="525.5" cy="129.2" r=".9"/><circle fill="' . $c0 . '" cx="517.2" cy="190.7" r=".9"/><circle fill="' . $c0 . '" cx="502.2" cy="217" r=".9"/><circle fill="' . $c0 . '" cx="517.5" cy="243.2" r=".9"/><circle fill="' . $c0 . '" cx="547.9" cy="243.1" r=".9"/><circle fill="' . $c0 . '" cx="562.9" cy="216.7" r=".9"/><circle fill="' . $c0 . '" cx="547.6" cy="190.5" r=".9"/><circle fill="' . $c0 . '" cx="364.6" cy="154.1" r="2.2"/><circle fill="' . $c0 . '" cx="403.3" cy="86.1" r="2.2"/><circle fill="' . $c0 . '" cx="481.7" cy="85.7" r="2.2"/><circle fill="' . $c0 . '" cx="521.2" cy="153.3" r="2.2"/><circle fill="' . $c0 . '" cx="482.4" cy="221.3" r="2.2"/><circle fill="' . $c0 . '" cx="404.1" cy="221.7" r="2.2"/><circle fill="' . $c0 . '" cx="54" cy="225.5" r="1.1"/><circle fill="' . $c0 . '" cx="73.6" cy="191.1" r="1.1"/><circle fill="' . $c0 . '" cx="113.3" cy="190.8" r="1.1"/><circle fill="' . $c0 . '" cx="133.3" cy="225.1" r="1.1"/><circle fill="' . $c0 . '" cx="113.7" cy="259.6" r="1.1"/><circle fill="' . $c0 . '" cx="74" cy="259.8" r="1.1"/><circle fill="' . $c0 . '" cx="895.6" cy="110.6" r="1.5"/><circle fill="' . $c0 . '" cx="869.3" cy="156.7" r="1.5"/><circle fill="' . $c0 . '" cx="896.1" cy="202.6" r="1.5"/><circle fill="' . $c0 . '" cx="949.2" cy="202.3" r="1.5"/><circle fill="' . $c0 . '" cx="975.5" cy="156.1" r="1.5"/><circle fill="' . $c0 . '" cx="948.7" cy="110.3" r="1.5"/><circle fill="' . $c0 . '" cx="540.2" cy="202.9" r="1.5"/><circle fill="' . $c0 . '" cx="513.9" cy="249" r="1.5"/><circle fill="' . $c0 . '" cx="540.7" cy="294.8" r="1.5"/><circle fill="' . $c0 . '" cx="593.8" cy="294.5" r="1.5"/><circle fill="' . $c0 . '" cx="620" cy="248.4" r="1.5"/><circle fill="' . $c0 . '" cx="593.3" cy="202.6" r="1.5"/></g><circle fill="' . $c0 . '" cx="140.3" cy="172.8" r="5.8"/><circle fill="' . $c0 . '" cx="204.7" cy="59.8" r="6.6"/><circle fill="' . $c0 . '" cx="139.1" cy="-52.5" r="6.2"/><circle fill="' . $c0 . '" cx="9.1" cy="-51.7" r="4.3"/><circle fill="' . $c0 . '" cx="-55.3" cy="61.2" r="5.8"/><circle fill="' . $c0 . '" cx="10.3" cy="173.5" r="6.3"/><circle fill="' . $c0 . '" cx="-110.3" cy="292.9" r="2"/><circle fill="' . $c0 . '" cx="-89.8" cy="256.9" r="1.3"/><circle fill="' . $c0 . '" cx="-110.7" cy="221" r="2.1"/><circle fill="' . $c0 . '" cx="-152.3" cy="221.3" r="1.6"/><circle fill="' . $c0 . '" cx="-172.8" cy="257.3" r="1.8"/><circle fill="' . $c0 . '" cx="-151.9" cy="293.2" r="1.4"/><circle fill="' . $c0 . '" cx="-40" cy="257.7" r="2.6"/><circle fill="' . $c0 . '" cx="-3.6" cy="193.8" r="3.8"/><circle fill="' . $c0 . '" cx="-40.7" cy="130.4" r="3.3"/><circle fill="' . $c0 . '" cx="-114.2" cy="130.8" r="2.9"/><circle fill="' . $c0 . '" cx="-150.6" cy="194.6" r="4"/><circle fill="' . $c0 . '" cx="-113.5" cy="258.1" r="4"/><circle fill="' . $c0 . '" cx="214.6" cy="78.5" r="2.1"/><circle fill="' . $c0 . '" cx="244.1" cy="26.7" r="2.5"/><circle fill="' . $c0 . '" cx="214" cy="-24.7" r="3.3"/><circle fill="' . $c0 . '" cx="154.4" cy="-24.4" r="2.4"/><circle fill="' . $c0 . '" cx="124.9" cy="27.4" r="2.9"/><circle fill="' . $c0 . '" cx="155" cy="78.8" r="2.3"/><circle fill="' . $c0 . '" cx="182.4" cy="223.5" r="4.6"/><circle fill="' . $c0 . '" cx="229" cy="141.9" r="4.9"/><circle fill="' . $c0 . '" cx="181.5" cy="60.7" r="3"/><circle fill="' . $c0 . '" cx="87.5" cy="61.2" r="2.8"/><circle fill="' . $c0 . '" cx="40.9" cy="142.9" r="3.1"/><circle fill="' . $c0 . '" cx="88.4" cy="224.1" r="3"/><circle fill="' . $c0 . '" cx="231.9" cy="283.3" r="2.3"/><circle fill="' . $c0 . '" cx="261.4" cy="231.6" r="2.4"/><circle fill="' . $c0 . '" cx="231.3" cy="180.2" r="2.4"/><circle fill="' . $c0 . '" cx="171.7" cy="180.5" r="1.9"/><circle fill="' . $c0 . '" cx="142.2" cy="232.2" r="2.4"/><circle fill="' . $c0 . '" cx="172.3" cy="283.7" r="2.9"/><circle fill="' . $c0 . '" cx="313.5" cy="221.4" r="1.2"/><circle fill="' . $c0 . '" cx="332.1" cy="188.8" r="1.2"/><circle fill="' . $c0 . '" cx="313.2" cy="156.5" r="1.3"/><circle fill="' . $c0 . '" cx="275.7" cy="156.7" r="1.7"/><circle fill="' . $c0 . '" cx="257.1" cy="189.2" r="1.2"/><circle fill="' . $c0 . '" cx="276" cy="221.6" r="1.6"/><circle fill="' . $c0 . '" cx="294" cy="275.5" r="1.4"/><circle fill="' . $c0 . '" cx="314.1" cy="240.2" r="1.9"/><circle fill="' . $c0 . '" cx="293.6" cy="205.1" r="1.6"/><circle fill="' . $c0 . '" cx="253" cy="205.3" r="1.9"/><circle fill="' . $c0 . '" cx="232.8" cy="240.6" r="1.9"/><circle fill="' . $c0 . '" cx="253.4" cy="275.7" r="2.2"/><circle fill="' . $c0 . '" cx="-123.5" cy="192.8" r="2.4"/><circle fill="' . $c0 . '" cx="-100" cy="151.5" r="1.5"/><circle fill="' . $c0 . '" cx="-124" cy="110.4" r="2.3"/><circle fill="' . $c0 . '" cx="-171.5" cy="110.7" r="2.6"/><circle fill="' . $c0 . '" cx="-195.1" cy="152" r="1.8"/><circle fill="' . $c0 . '" cx="-171.1" cy="193" r="1.3"/><circle fill="' . $c0 . '" cx="446.5" cy="160.7" r="2.2"/><circle fill="' . $c0 . '" cx="479.1" cy="103.4" r="2.4"/><circle fill="' . $c0 . '" cx="445.8" cy="46.5" r="2.4"/><circle fill="' . $c0 . '" cx="379.9" cy="46.9" r="1.9"/><circle fill="' . $c0 . '" cx="347.3" cy="104.1" r="3.2"/><circle fill="' . $c0 . '" cx="380.5" cy="161" r="3.5"/><circle fill="' . $c0 . '" cx="305.2" cy="170.4" r="3.3"/><circle fill="' . $c0 . '" cx="338.2" cy="112.5" r="2.6"/><circle fill="' . $c0 . '" cx="304.6" cy="55" r="2.7"/><circle fill="' . $c0 . '" cx="237.9" cy="55.4" r="2.6"/><circle fill="' . $c0 . '" cx="205" cy="113.3" r="2.2"/><circle fill="' . $c0 . '" cx="238.6" cy="170.8" r="3"/><circle fill="' . $c0 . '" cx="343.7" cy="145.6" r="1.4"/><circle fill="' . $c0 . '" cx="363" cy="111.9" r="1.7"/><circle fill="' . $c0 . '" cx="343.4" cy="78.4" r="1.7"/><circle fill="' . $c0 . '" cx="304.5" cy="78.6" r="1.2"/><circle fill="' . $c0 . '" cx="285.3" cy="112.3" r="1.4"/><circle fill="' . $c0 . '" cx="304.9" cy="145.8" r="1.3"/><circle fill="' . $c0 . '" cx="-7.7" cy="163.3" r="3"/><circle fill="' . $c0 . '" cx="24.7" cy="106.6" r="1.9"/><circle fill="' . $c0 . '" cx="-8.3" cy="50.3" r="2.7"/><circle fill="' . $c0 . '" cx="-73.5" cy="50.6" r="3"/><circle fill="' . $c0 . '" cx="-105.9" cy="107.3" r="2.5"/><circle fill="' . $c0 . '" cx="-72.9" cy="163.7" r="1.8"/><circle fill="' . $c0 . '" cx="75.7" cy="38.1" r="4.1"/><circle fill="' . $c0 . '" cx="115.3" cy="-31.3" r="4.2"/><circle fill="' . $c0 . '" cx="74.9" cy="-100.2" r="4"/><circle fill="' . $c0 . '" cx="-4.9" cy="-99.8" r="3"/><circle fill="' . $c0 . '" cx="-44.5" cy="-30.4" r="4.2"/><circle fill="' . $c0 . '" cx="-4.2" cy="38.6" r="3.7"/><circle fill="' . $c0 . '" cx="758.9" cy="183.3" r="2.9"/><circle fill="' . $c0 . '" cx="716.2" cy="258.1" r="3.2"/><circle fill="' . $c0 . '" cx="759.7" cy="332.5" r="4.4"/><circle fill="' . $c0 . '" cx="845.8" cy="332" r="2.6"/><circle fill="' . $c0 . '" cx="888.5" cy="257.2" r="3.9"/><circle fill="' . $c0 . '" cx="845" cy="182.8" r="3.8"/><circle fill="' . $c0 . '" cx="904.8" cy="158.1" r="1.8"/><circle fill="' . $c0 . '" cx="878.1" cy="204.9" r="2.8"/><circle fill="' . $c0 . '" cx="905.3" cy="251.4" r="2.2"/><circle fill="' . $c0 . '" cx="959.2" cy="251.1" r="1.8"/><circle fill="' . $c0 . '" cx="985.9" cy="204.3" r="2.6"/><circle fill="' . $c0 . '" cx="958.7" cy="157.8" r="1.8"/><circle fill="' . $c0 . '" cx="1008.5" cy="209.4" r="4.2"/><circle fill="' . $c0 . '" cx="966.1" cy="283.7" r="3.7"/><circle fill="' . $c0 . '" cx="1009.3" cy="357.5" r="3.3"/><circle fill="' . $c0 . '" cx="1094.8" cy="357.1" r="4.8"/><circle fill="' . $c0 . '" cx="1137.1" cy="282.8" r="3.1"/><circle fill="' . $c0 . '" cx="1094" cy="209" r="4.2"/><circle fill="' . $c0 . '" cx="911.1" cy="330.1" r="2.7"/><circle fill="' . $c0 . '" cx="885.8" cy="374.4" r="2.7"/><circle fill="' . $c0 . '" cx="911.6" cy="418.5" r="1.9"/><circle fill="' . $c0 . '" cx="962.6" cy="418.2" r="2.7"/><circle fill="' . $c0 . '" cx="987.9" cy="373.9" r="1.6"/><circle fill="' . $c0 . '" cx="962.1" cy="329.8" r="2.8"/><circle fill="' . $c0 . '" cx="898.2" cy="375.1" r="1.1"/><circle fill="' . $c0 . '" cx="880.1" cy="406.9" r="1.8"/><circle fill="' . $c0 . '" cx="898.6" cy="438.4" r="1.3"/><circle fill="' . $c0 . '" cx="935.1" cy="438.2" r="1.9"/><circle fill="' . $c0 . '" cx="953.2" cy="406.5" r="1.5"/><circle fill="' . $c0 . '" cx="934.7" cy="374.9" r="1.6"/><circle fill="' . $c0 . '" cx="885.2" cy="463.8" r="1.5"/><circle fill="' . $c0 . '" cx="867.2" cy="495.6" r="1.3"/><circle fill="' . $c0 . '" cx="885.6" cy="527.1" r="1.6"/><circle fill="' . $c0 . '" cx="922.1" cy="526.9" r="1.5"/><circle fill="' . $c0 . '" cx="940.2" cy="495.2" r="1.4"/><circle fill="' . $c0 . '" cx="921.8" cy="463.6" r="1"/><circle fill="' . $c0 . '" cx="834.2" cy="54.3" r="2.9"/><circle fill="' . $c0 . '" cx="806.3" cy="103.2" r="2.7"/><circle fill="' . $c0 . '" cx="834.7" cy="151.8" r="2.3"/><circle fill="' . $c0 . '" cx="891.1" cy="151.5" r="2.5"/><circle fill="' . $c0 . '" cx="919" cy="102.6" r="2.2"/><circle fill="' . $c0 . '" cx="890.5" cy="54" r="2.8"/><circle fill="' . $c0 . '" cx="797.6" cy="76.8" r="1.5"/><circle fill="' . $c0 . '" cx="781.8" cy="104.6" r="1.2"/><circle fill="' . $c0 . '" cx="797.9" cy="132.3" r="1.1"/><circle fill="' . $c0 . '" cx="829.9" cy="132.1" r="1.3"/><circle fill="' . $c0 . '" cx="845.8" cy="104.3" r="1.1"/><circle fill="' . $c0 . '" cx="829.6" cy="76.7" r="1.7"/><circle fill="' . $c0 . '" cx="653.3" cy="277.8" r="2.9"/><circle fill="' . $c0 . '" cx="624.2" cy="328.7" r="3.2"/><circle fill="' . $c0 . '" cx="653.8" cy="379.2" r="2.4"/><circle fill="' . $c0 . '" cx="712.4" cy="378.9" r="2.3"/><circle fill="' . $c0 . '" cx="741.4" cy="328" r="2.1"/><circle fill="' . $c0 . '" cx="711.8" cy="277.4" r="2.1"/><circle fill="' . $c0 . '" cx="675.9" cy="133.6" r="3.4"/><circle fill="' . $c0 . '" cx="626.2" cy="220.9" r="5.6"/><circle fill="' . $c0 . '" cx="676.9" cy="307.6" r="4.9"/><circle fill="' . $c0 . '" cx="777.3" cy="307" r="4.5"/><circle fill="' . $c0 . '" cx="827.1" cy="219.8" r="4.9"/><circle fill="' . $c0 . '" cx="776.4" cy="133.1" r="3.4"/><circle fill="' . $c0 . '" cx="668.8" cy="123.9" r="1.3"/><circle fill="' . $c0 . '" cx="647.3" cy="161.7" r="2.3"/><circle fill="' . $c0 . '" cx="669.3" cy="199.2" r="1.8"/><circle fill="' . $c0 . '" cx="712.7" cy="199" r="2.2"/><circle fill="' . $c0 . '" cx="734.3" cy="161.2" r="1.9"/><circle fill="' . $c0 . '" cx="712.3" cy="123.7" r="1.3"/><circle fill="' . $c0 . '" cx="570.2" cy="128.9" r="1"/><circle fill="' . $c0 . '" cx="555" cy="155.5" r="1.3"/><circle fill="' . $c0 . '" cx="570.5" cy="182" r="1.7"/><circle fill="' . $c0 . '" cx="601.1" cy="181.8" r="1.4"/><circle fill="' . $c0 . '" cx="616.3" cy="155.2" r="1.3"/><circle fill="' . $c0 . '" cx="600.8" cy="128.8" r="1"/><circle fill="' . $c0 . '" cx="505.2" cy="138.9" r="1.2"/><circle fill="' . $c0 . '" cx="494" cy="158.7" r=".7"/><circle fill="' . $c0 . '" cx="505.4" cy="178.3" r=".9"/><circle fill="' . $c0 . '" cx="528.2" cy="178.2" r=".8"/><circle fill="' . $c0 . '" cx="539.4" cy="158.4" r=".8"/><circle fill="' . $c0 . '" cx="528" cy="138.8" r=".8"/><circle fill="' . $c0 . '" cx="515.9" cy="194.6" r="1"/><circle fill="' . $c0 . '" cx="500.1" cy="222.3" r="1.6"/><circle fill="' . $c0 . '" cx="516.2" cy="249.8" r="1.7"/><circle fill="' . $c0 . '" cx="548.1" cy="249.6" r="1.1"/><circle fill="' . $c0 . '" cx="563.8" cy="222" r="1"/><circle fill="' . $c0 . '" cx="547.8" cy="194.5" r="1.4"/><circle fill="' . $c0 . '" cx="418.9" cy="199.9" r="1.1"/><circle fill="' . $c0 . '" cx="433.3" cy="174.7" r="1.3"/><circle fill="' . $c0 . '" cx="462.3" cy="174.5" r="1.4"/><circle fill="' . $c0 . '" cx="476.9" cy="199.6" r="1.3"/><circle fill="' . $c0 . '" cx="462.6" cy="224.8" r=".8"/><circle fill="' . $c0 . '" cx="433.6" cy="224.9" r="1.6"/><circle fill="' . $c0 . '" cx="4.8" cy="222.6" r="1.3"/><circle fill="' . $c0 . '" cx="19.1" cy="197.4" r="1.2"/><circle fill="' . $c0 . '" cx="48.1" cy="197.2" r="1.6"/><circle fill="' . $c0 . '" cx="62.8" cy="222.2" r="1.5"/><circle fill="' . $c0 . '" cx="48.4" cy="247.4" r="1.5"/><circle fill="' . $c0 . '" cx="19.4" cy="247.6" r=".9"/><circle fill="' . $c0 . '" cx="934.3" cy="115.3" r="2"/><circle fill="' . $c0 . '" cx="915.6" cy="148.3" r="1.7"/><circle fill="' . $c0 . '" cx="934.7" cy="181" r="1.1"/><circle fill="' . $c0 . '" cx="972.6" cy="180.8" r="1.9"/><circle fill="' . $c0 . '" cx="991.4" cy="147.9" r="1.8"/><circle fill="' . $c0 . '" cx="972.2" cy="115.1" r="1.1"/><circle fill="' . $c0 . '" cx="1040.9" cy="111.5" r="2.9"/><circle fill="' . $c0 . '" cx="1008.2" cy="168.9" r="2.1"/><circle fill="' . $c0 . '" cx="1041.5" cy="225.9" r="3.6"/><circle fill="' . $c0 . '" cx="1107.5" cy="225.5" r="2"/><circle fill="' . $c0 . '" cx="1140.2" cy="168.2" r="3.1"/><circle fill="' . $c0 . '" cx="1106.9" cy="111.2" r="2.4"/><circle fill="' . $c0 . '" cx="341.1" cy="168" r="1.8"/><circle fill="' . $c0 . '" cx="360.6" cy="133.8" r="2"/><circle fill="' . $c0 . '" cx="399.9" cy="133.6" r="1.7"/><circle fill="' . $c0 . '" cx="419.8" cy="167.6" r="1.5"/><circle fill="' . $c0 . '" cx="400.3" cy="201.8" r="1.2"/><circle fill="' . $c0 . '" cx="361" cy="202" r="1.1"/><circle fill="' . $c0 . '" cx="587" cy="193.5" r="2.3"/><circle fill="' . $c0 . '" cx="560.4" cy="240.1" r="2"/><circle fill="' . $c0 . '" cx="587.5" cy="286.4" r="2"/><circle fill="' . $c0 . '" cx="641.1" cy="286.1" r="2.5"/><circle fill="' . $c0 . '" cx="667.7" cy="239.5" r="1.5"/><circle fill="' . $c0 . '" cx="640.6" cy="193.2" r="1.9"/><circle fill="' . $c0 . '" cx="537.9" cy="212.1" r="2.1"/><circle fill="' . $c0 . '" cx="519" cy="245.2" r="1.9"/><circle fill="' . $c0 . '" cx="538.3" cy="278.2" r="2.1"/><circle fill="' . $c0 . '" cx="576.5" cy="278" r="2"/><circle fill="' . $c0 . '" cx="595.4" cy="244.8" r="1.2"/><circle fill="' . $c0 . '" cx="576.1" cy="211.8" r="1.9"/><circle fill="' . $c0 . '" cx="871.8" cy="194.3" r="2.9"/><circle fill="' . $c0 . '" cx="840" cy="250.1" r="3.5"/><circle fill="' . $c0 . '" cx="872.4" cy="305.5" r="2.6"/><circle fill="' . $c0 . '" cx="936.6" cy="305.1" r="2.3"/><circle fill="' . $c0 . '" cx="968.4" cy="249.4" r="2.7"/><circle fill="' . $c0 . '" cx="936" cy="194" r="2.3"/><circle fill="' . $c0 . '" cx="789.8" cy="317.5" r="3.8"/><circle fill="' . $c0 . '" cx="750.9" cy="385.7" r="3.6"/><circle fill="' . $c0 . '" cx="790.6" cy="453.5" r="4"/><circle fill="' . $c0 . '" cx="869.1" cy="453.1" r="3.7"/><circle fill="' . $c0 . '" cx="908" cy="384.8" r="3.4"/><circle fill="' . $c0 . '" cx="868.4" cy="317" r="2.4"/><g opacity=".6"><path fill="' . $c1 . '" d="m-151.905 292.62 41.5-.23.006 1.1-41.5.23z"/><path fill="' . $c1 . '" d="m-110.84 292.597 20.547-36.055.956.544-20.547 36.056z"/><path fill="' . $c1 . '" d="m-111.199 221.303.95-.555 20.925 35.84-.95.554z"/><path fill="' . $c1 . '" d="m-152.305 220.72 41.5-.232.006 1.1-41.5.231z"/><path fill="' . $c1 . '" d="m-173.334 257.047 20.551-36.055.956.544-20.55 36.056z"/><path fill="' . $c1 . '" d="m-173.297 257.618.95-.555 20.924 35.84-.95.554zM154.998 77.968l59.6-.333.01 1.6-59.6.333z"/><path fill="' . $c1 . '" d="m213.881 78.111 29.514-51.78 1.39.792-29.514 51.78z"/><path fill="' . $c1 . '" d="m213.375-24.353 1.382-.806 30.056 51.464-1.382.807z"/><path fill="' . $c1 . '" d="m154.399-25.134 59.6-.333.009 1.6-59.6.333z"/><path fill="' . $c1 . '" d="m124.247 26.966 29.514-51.78 1.39.792-29.514 51.78z"/><path fill="' . $c1 . '" d="m124.28 27.755 1.381-.807 30.057 51.464-1.382.807zM172.299 282.87l59.6-.332.009 1.6-59.6.333z"/><path fill="' . $c1 . '" d="m231.266 282.938 29.514-51.781 1.39.792-29.514 51.78z"/><path fill="' . $c1 . '" d="m230.684 180.556 1.381-.807 30.057 51.465-1.382.806z"/><path fill="' . $c1 . '" d="m171.699 179.67 59.6-.333.009 1.6-59.6.332z"/><path fill="' . $c1 . '" d="m141.584 231.882 29.514-51.78 1.39.791-29.514 51.78z"/><path fill="' . $c1 . '" d="m141.589 232.663 1.381-.807 30.056 51.465-1.381.807zM253.401 275.118l40.6-.227.006 1.1-40.6.227z"/><path fill="' . $c1 . '" d="m293.543 275.261 20.105-35.273.956.544-20.105 35.274z"/><path fill="' . $c1 . '" d="m293.106 205.368.95-.555 20.494 35.046-.95.555z"/><path fill="' . $c1 . '" d="m253.001 204.816 40.6-.226.007 1.1-40.6.226z"/><path fill="' . $c1 . '" d="m232.372 240.337 20.105-35.273.956.544-20.105 35.274z"/><path fill="' . $c1 . '" d="m232.415 240.836.95-.555 20.494 35.05-.95.555zM-171.106 192.436l47.5-.265.008 1.3-47.5.265z"/><path fill="' . $c1 . '" d="m-124.055 192.427 23.522-41.268 1.13.644-23.523 41.268z"/><path fill="' . $c1 . '" d="m-124.495 110.748 1.122-.656 23.973 41.007-1.122.656z"/><path fill="' . $c1 . '" d="m-171.506 110.035 47.5-.266.007 1.3-47.5.266z"/><path fill="' . $c1 . '" d="m-195.649 151.698 23.522-41.268 1.13.644-23.523 41.268z"/><path fill="' . $c1 . '" d="m-195.628 152.256 1.122-.656 23.969 41.007-1.123.656zM304.902 145.31l38.8-.216.006 1-38.8.217z"/><path fill="' . $c1 . '" d="m343.256 145.394 19.214-33.71.869.496-19.214 33.709z"/><path fill="' . $c1 . '" d="m342.963 78.6.864-.503 19.559 33.507-.864.504z"/><path fill="' . $c1 . '" d="m304.502 78.11 38.8-.217.006 1-38.8.217z"/><path fill="' . $c1 . '" d="m284.814 112.043 19.21-33.71.869.496-19.21 33.71z"/><path fill="' . $c1 . '" d="m284.9 112.595.864-.504 19.563 33.507-.863.505zM-72.906 162.784l65.3-.364.01 1.7-65.3.364z"/><path fill="' . $c1 . '" d="M-8.397 162.874 23.94 106.14l1.477.842-32.337 56.733z"/><path fill="' . $c1 . '" d="m-9.063 50.718 1.467-.859 32.97 56.367-1.467.859z"/><path fill="' . $c1 . '" d="m-73.505 49.782 65.3-.364.009 1.7-65.3.364z"/><path fill="' . $c1 . '" d="m-106.63 106.878 32.337-56.732 1.477.842-32.336 56.732z"/><path fill="' . $c1 . '" d="m-106.562 107.776 1.468-.859 32.97 56.367-1.468.859z"/></g><g opacity=".8"><path fill="' . $c0 . '" d="m10.292 171.766 130-.726.018 3.4-130 .726z"/><path fill="' . $c0 . '" d="m138.877 171.96 64.376-112.945 2.954 1.684-64.376 112.944z"/><path fill="' . $c0 . '" d="m137.634-51.54 2.935-1.717L206.193 58.96l-2.935 1.716z"/><path fill="' . $c0 . '" d="m9.092-53.438 130-.726.019 3.4-130 .726z"/><path fill="' . $c0 . '" d="M-56.886 60.416 7.49-52.528l2.954 1.683L-53.932 62.1z"/><path fill="' . $c0 . '" d="m-56.77 62.14 2.935-1.717L11.79 172.639l-2.935 1.716zM-113.507 257.11l73.5-.411.011 1.9-73.5.41z"/><path fill="' . $c0 . '" d="m-40.855 257.226 36.397-63.856 1.65.94-36.397 63.857z"/><path fill="' . $c0 . '" d="m-41.583 130.936 1.64-.959L-2.84 193.43l-1.64.959z"/><path fill="' . $c0 . '" d="m-114.207 129.807 73.5-.41.01 1.9-73.5.41z"/><path fill="' . $c0 . '" d="m-151.467 194.097 36.397-63.856 1.65.94-36.396 63.857z"/><path fill="' . $c0 . '" d="m-151.42 195.117 1.64-.96 37.102 63.453-1.64.96zM88.395 222.866l94-.525.014 2.5-94 .525z"/><path fill="' . $c0 . '" d="m181.398 222.964 46.549-81.667 2.172 1.238-46.549 81.667z"/><path fill="' . $c0 . '" d="m180.45 61.37 2.157-1.263 47.47 81.132-2.158 1.262z"/><path fill="' . $c0 . '" d="m87.495 59.963 94-.524.014 2.5-94 .524z"/><path fill="' . $c0 . '" d="m39.846 142.29 46.549-81.667 2.172 1.238-46.549 81.667z"/><path fill="' . $c0 . '" d="M39.842 143.575 42 142.312l47.47 81.131-2.158 1.263zM380.502 160.186l65.9-.367.01 1.7-65.9.367z"/><path fill="' . $c0 . '" d="m445.746 160.289 32.634-57.254 1.477.842-32.634 57.254z"/><path fill="' . $c0 . '" d="m445.115 46.934 1.468-.858 33.24 56.905-1.468.858z"/><path fill="' . $c0 . '" d="m379.902 45.984 65.9-.367.009 1.7-65.9.367z"/><path fill="' . $c0 . '" d="m346.486 103.708 32.634-57.254 1.477.842-32.634 57.254z"/><path fill="' . $c0 . '" d="m346.494 104.557 1.468-.857 33.24 56.905-1.468.857zM238.6 169.889l66.6-.372.01 1.8-66.6.372z"/><path fill="' . $c0 . '" d="m304.49 169.98 32.98-57.862 1.564.891-32.98 57.862z"/><path fill="' . $c0 . '" d="m303.806 55.395 1.554-.908 33.593 57.51-1.554.907z"/><path fill="' . $c0 . '" d="m237.9 54.487 66.6-.372.01 1.8-66.6.372z"/><path fill="' . $c0 . '" d="m204.154 112.84 32.98-57.863 1.564.892-32.98 57.862z"/><path fill="' . $c0 . '" d="m204.225 113.684 1.554-.908 33.593 57.51-1.554.907zM-4.205 37.523l79.9-.445.011 2.1-79.9.445z"/><path fill="' . $c0 . '" d="m74.813 37.648 39.566-69.417 1.825 1.04-39.567 69.417z"/><path fill="' . $c0 . '" d="m74.002-99.697 1.814-1.06 40.317 68.986-1.813 1.06z"/><path fill="' . $c0 . '" d="m-4.905-100.879 79.9-.446.011 2.1-79.9.446z"/><path fill="' . $c0 . '" d="m-45.474-30.917 39.567-69.417 1.824 1.04-39.566 69.417z"/><path fill="' . $c0 . '" d="m-45.428-29.902 1.814-1.06 40.317 68.986-1.813 1.06z"/></g><g opacity=".3"><path fill="' . $c0 . '" d="m276.002 221.108 37.5-.209.006 1-37.5.21z"/><path fill="' . $c0 . '" d="m313.122 221.096 18.57-32.58.868.495-18.57 32.58z"/><path fill="' . $c0 . '" d="m312.715 156.722.863-.505 18.941 32.366-.863.505z"/><path fill="' . $c0 . '" d="m275.702 156.207 37.5-.21.006 1-37.5.21z"/><path fill="' . $c0 . '" d="m256.758 188.992 18.57-32.58.869.496-18.57 32.58z"/><path fill="' . $c0 . '" d="m256.702 189.506.863-.505 18.942 32.362-.863.505zM4.373 222.84l.95-.556 14.64 25.036-.95.555z"/><path fill="' . $c0 . '" d="m4.32 222.25 14.36-25.195.956.544-14.36 25.196z"/><path fill="' . $c0 . '" d="m19.097 196.784 29-.162.007 1.1-29 .162z"/><path fill="' . $c0 . '" d="m47.653 197.461.95-.555 14.638 25.033-.95.555z"/><path fill="' . $c0 . '" d="m47.966 247.179 14.361-25.195.956.544-14.361 25.195z"/><path fill="' . $c0 . '" d="m19.398 247.085 29-.162.006 1.1-29 .162zM340.384 168.406l1.468-.858 19.874 34.022-1.468.858z"/><path fill="' . $c0 . '" d="m340.277 167.611 19.511-34.23 1.477.841-19.51 34.231z"/><path fill="' . $c0 . '" d="m360.6 132.912 39.4-.22.01 1.7-39.4.22z"/><path fill="' . $c0 . '" d="m399.18 134.034 1.469-.858 19.87 34.022-1.469.858z"/><path fill="' . $c0 . '" d="m399.582 201.328 19.51-34.23 1.478.841-19.511 34.231z"/><path fill="' . $c0 . '" d="m361.001 201.113 39.4-.22.01 1.7-39.4.22z"/></g><g opacity=".6"><path fill="' . $c1 . '" d="m904.81 157.353 53.9-.301.008 1.4-53.9.3z"/><path fill="' . $c1 . '" d="m877.54 204.548 26.69-46.828 1.217.693-26.691 46.829z"/><path fill="' . $c1 . '" d="m877.503 205.233 1.209-.707 27.214 46.527-1.209.706z"/><path fill="' . $c1 . '" d="m905.31 250.754 53.9-.3.009 1.4-53.9.3z"/><path fill="' . $c1 . '" d="m958.624 250.764 26.691-46.829 1.217.694-26.692 46.828z"/><path fill="' . $c1 . '" d="m958.127 158.152 1.208-.707 27.214 46.527-1.208.706zM911.11 329.447l51-.284.008 1.3-51 .284z"/><path fill="' . $c1 . '" d="m885.312 374.07 25.255-44.31 1.13.644-25.256 44.31z"/><path fill="' . $c1 . '" d="m885.22 374.732 1.121-.656 25.75 44.023-1.122.656z"/><path fill="' . $c1 . '" d="m911.61 417.749 51-.285.008 1.3-51 .285z"/><path fill="' . $c1 . '" d="m962 417.843 25.254-44.309 1.13.644-25.255 44.309z"/><path fill="' . $c1 . '" d="m961.523 330.152 1.122-.657 25.75 44.023-1.122.657zM834.21 53.558l56.3-.314.008 1.5-56.3.314z"/><path fill="' . $c1 . '" d="m805.714 102.847 27.88-48.914 1.303.743-27.88 48.914z"/><path fill="' . $c1 . '" d="m805.744 103.608 1.295-.757 28.398 48.615-1.295.757z"/><path fill="' . $c1 . '" d="m834.71 151.06 56.3-.314.008 1.5-56.3.314z"/><path fill="' . $c1 . '" d="m890.484 151.104 27.88-48.913 1.303.743-27.88 48.913z"/><path fill="' . $c1 . '" d="m889.92 54.317 1.295-.757 28.397 48.615-1.295.757zM653.306 276.968l58.6-.328.008 1.5-58.6.328z"/><path fill="' . $c1 . '" d="m623.661 328.292 29.019-50.911 1.303.742-29.019 50.912z"/><path fill="' . $c1 . '" d="m623.645 329.05 1.295-.758 29.599 50.578-1.295.758z"/><path fill="' . $c1 . '" d="m653.806 378.47 58.6-.328.009 1.5-58.6.328z"/><path fill="' . $c1 . '" d="m711.757 378.573 29.02-50.912 1.302.743-29.018 50.912z"/><path fill="' . $c1 . '" d="m711.2 277.755 1.295-.757 29.588 50.583-1.295.758zM587.005 192.653l53.6-.3.01 1.7-53.6.3z"/><path fill="' . $c1 . '" d="m559.665 239.642 26.542-46.567 1.477.842-26.542 46.567z"/><path fill="' . $c1 . '" d="m559.657 240.478 1.467-.859 27.089 46.252-1.467.859z"/><path fill="' . $c1 . '" d="m587.505 285.554 53.6-.3.01 1.7-53.6.3z"/><path fill="' . $c1 . '" d="m640.377 285.637 26.543-46.568 1.477.842-26.543 46.568z"/><path fill="' . $c1 . '" d="m639.844 193.564 1.466-.86 27.09 46.252-1.467.86z"/></g><g opacity=".3"><path fill="' . $c0 . '" d="m898.211 374.608 36.5-.204.006 1-36.5.204z"/><path fill="' . $c0 . '" d="m879.71 406.618 18.075-31.712.869.496-18.075 31.71z"/><path fill="' . $c0 . '" d="m879.76 407.143.862-.504 18.422 31.51-.863.505z"/><path fill="' . $c0 . '" d="m898.611 437.909 36.5-.204.006 1-36.5.204z"/><path fill="' . $c0 . '" d="m934.684 437.963 18.071-31.711.87.495-18.072 31.711z"/><path fill="' . $c0 . '" d="m934.342 375.17.864-.505 18.421 31.51-.863.505zM885.212 463.41l36.5-.204.005 1-36.5.203z"/><path fill="' . $c0 . '" d="m866.644 495.345 18.071-31.711.869.495-18.071 31.711z"/><path fill="' . $c0 . '" d="m866.752 495.868.863-.505 18.422 31.51-.864.506z"/><path fill="' . $c0 . '" d="m885.612 526.71 36.5-.204.005 1-36.5.204z"/><path fill="' . $c0 . '" d="m921.777 526.754 18.075-31.712.868.496-18.074 31.71z"/><path fill="' . $c0 . '" d="m921.335 463.894.863-.505 18.422 31.51-.864.506zM797.61 76.39l32-.178.005.8-32 .179z"/><path fill="' . $c0 . '" d="m781.355 104.418 15.843-27.802.695.397-15.843 27.801z"/><path fill="' . $c0 . '" d="m781.377 104.882.69-.404 16.16 27.62-.69.403z"/><path fill="' . $c0 . '" d="m797.91 131.891 32-.178.005.8-32 .178z"/><path fill="' . $c0 . '" d="m829.576 131.862 15.843-27.801.695.396-15.843 27.802z"/><path fill="' . $c0 . '" d="m829.262 76.861.69-.404 16.16 27.62-.69.403zM668.806 123.124l43.5-.243.009 1.5-43.5.243z"/><path fill="' . $c0 . '" d="m646.614 161.34 21.54-37.794 1.304.743-21.541 37.793z"/><path fill="' . $c0 . '" d="m646.598 162.098 1.295-.757 21.95 37.554-1.295.757z"/><path fill="' . $c0 . '" d="m669.306 198.424 43.5-.243.009 1.5-43.5.243z"/><path fill="' . $c0 . '" d="m712.08 198.567 21.541-37.793 1.303.743-21.54 37.793z"/><path fill="' . $c0 . '" d="m711.6 124.082 1.295-.757 21.95 37.553-1.295.757zM570.206 128.388l30.6-.171.006 1.1-30.6.17z"/><path fill="' . $c0 . '" d="m554.592 155.297 15.153-26.586.956.545-15.154 26.585z"/><path fill="' . $c0 . '" d="m554.553 155.89.95-.555 15.447 26.413-.95.556z"/><path fill="' . $c0 . '" d="m570.506 181.488 30.6-.17.006 1.1-30.6.17z"/><path fill="' . $c0 . '" d="m600.716 181.588 15.154-26.585.955.544-15.153 26.585z"/><path fill="' . $c0 . '" d="m600.375 129.083.95-.555 15.45 26.414-.95.555zM505.206 138.566l22.7-.127.004.8-22.7.127z"/><path fill="' . $c0 . '" d="m493.568 158.515 11.239-19.722.695.396-11.24 19.722z"/><path fill="' . $c0 . '" d="m493.614 158.865.69-.403 11.45 19.601-.69.404z"/><path fill="' . $c0 . '" d="m505.406 177.967 22.7-.127.005.8-22.7.127z"/><path fill="' . $c0 . '" d="m527.817 178.036 11.241-19.721.695.396-11.24 19.722z"/><path fill="' . $c0 . '" d="m527.655 139.051.691-.403 11.45 19.601-.69.404zM515.906 194.192l31.9-.178.005 1-31.9.178z"/><path fill="' . $c0 . '" d="m499.735 222.064 15.797-27.714.869.495-15.797 27.715z"/><path fill="' . $c0 . '" d="m499.682 222.534.863-.505 16.097 27.54-.863.504z"/><path fill="' . $c0 . '" d="m516.205 249.293 31.9-.178.006 1-31.9.178z"/><path fill="' . $c0 . '" d="m547.593 249.41 15.794-27.715.869.495-15.794 27.714z"/><path fill="' . $c0 . '" d="m547.328 194.701.863-.504 16.087 27.546-.863.504zM418.44 200.164l.949-.556 14.64 25.033-.95.555z"/><path fill="' . $c0 . '" d="m418.43 199.605 14.361-25.195.956.544-14.36 25.195z"/><path fill="' . $c0 . '" d="m433.304 174.184 29-.162.006 1.1-29 .162z"/><path fill="' . $c0 . '" d="m461.815 174.756.95-.556 14.638 25.033-.95.555z"/><path fill="' . $c0 . '" d="m462.126 224.446 14.361-25.195.956.545-14.36 25.195z"/><path fill="' . $c0 . '" d="m433.604 224.384 29-.162.006 1.1-29 .162zM934.312 114.807l37.9-.21.005 1-37.9.21z"/><path fill="' . $c0 . '" d="m915.074 148.02 18.764-32.928.869.495-18.765 32.928z"/><path fill="' . $c0 . '" d="m915.077 148.556.863-.505 19.132 32.715-.863.505z"/><path fill="' . $c0 . '" d="m934.712 180.509 37.9-.212.006 1-37.9.212z"/><path fill="' . $c0 . '" d="m972.167 180.573 18.768-32.928.87.496-18.769 32.927z"/><path fill="' . $c0 . '" d="m971.76 115.387.863-.505 19.132 32.716-.864.505zM537.906 211.61l38.2-.213.006 1-38.2.213z"/><path fill="' . $c0 . '" d="m518.61 244.996 18.914-33.188.868.495-18.913 33.188z"/><path fill="' . $c0 . '" d="m518.596 245.417.863-.505 19.298 32.966-.863.506z"/><path fill="' . $c0 . '" d="m538.306 277.71 38.2-.212.005 1-38.2.213z"/><path fill="' . $c0 . '" d="m576.05 277.805 18.916-33.189.869.496-18.917 33.188z"/><path fill="' . $c0 . '" d="m575.719 212.043.863-.505 19.295 32.97-.863.506z"/></g><g opacity=".8"><path fill="' . $c0 . '" d="m758.906 182.143 86.1-.48.013 2.3-86.1.48z"/><path fill="' . $c0 . '" d="m715.283 257.557 42.637-74.804 1.998 1.14-42.637 74.803z"/><path fill="' . $c0 . '" d="m715.207 258.685 1.986-1.162 43.489 74.313-1.985 1.162z"/><path fill="' . $c0 . '" d="m759.706 331.345 86.1-.48.013 2.3-86.1.48z"/><path fill="' . $c0 . '" d="m844.923 331.474 42.636-74.803 1.999 1.139-42.637 74.803z"/><path fill="' . $c0 . '" d="m844.026 183.394 1.985-1.162 43.49 74.313-1.986 1.161zM1008.51 208.342l85.5-.477.013 2.3-85.5.477z"/><path fill="' . $c0 . '" d="m965.258 283.164 42.34-74.282 1.998 1.139-42.34 74.282z"/><path fill="' . $c0 . '" d="m965.192 284.282 1.985-1.161 43.17 73.803-1.986 1.162z"/><path fill="' . $c0 . '" d="m1009.31 356.444 85.5-.477.013 2.3-85.5.477z"/><path fill="' . $c0 . '" d="m1093.86 356.531 42.34-74.282 1.998 1.139-42.34 74.282z"/><path fill="' . $c0 . '" d="m1092.984 209.573 1.986-1.16 43.135 73.82-1.986 1.16zM675.904 132.282l100.4-.56.014 2.6-100.4.56z"/><path fill="' . $c0 . '" d="m625.007 220.235 49.718-87.228 2.259 1.288-49.718 87.227z"/><path fill="' . $c0 . '" d="m625.025 221.526 2.245-1.312 50.672 86.675-2.245 1.312z"/><path fill="' . $c0 . '" d="m676.904 306.285 100.4-.56.015 2.6-100.4.56z"/><path fill="' . $c0 . '" d="m776.239 306.376 49.718-87.227 2.259 1.287-49.718 87.228z"/><path fill="' . $c0 . '" d="m775.235 133.709 2.245-1.312 50.672 86.675-2.245 1.312zM1040.912 110.686l66-.369.01 1.7-66 .369z"/><path fill="' . $c0 . '" d="m1007.494 168.512 32.684-57.34 1.477.841-32.684 57.341z"/><path fill="' . $c0 . '" d="m1007.412 169.362 1.467-.858 33.29 56.985-1.467.857z"/><path fill="' . $c0 . '" d="m1041.512 224.988 66-.369.01 1.7-66 .369z"/><path fill="' . $c0 . '" d="m1106.843 225.08 32.684-57.34 1.477.842-32.684 57.34z"/><path fill="' . $c0 . '" d="m1106.127 111.673 1.468-.858 33.29 56.985-1.467.857zM871.81 193.482l64.2-.358.009 1.7-64.2.358z"/><path fill="' . $c0 . '" d="m839.33 249.704 31.793-55.777 1.477.842-31.792 55.777z"/><path fill="' . $c0 . '" d="m839.317 250.456 1.468-.859 32.414 55.418-1.467.858z"/><path fill="' . $c0 . '" d="m872.41 304.684 64.2-.359.01 1.7-64.2.359z"/><path fill="' . $c0 . '" d="m935.885 304.704 31.791-55.777 1.477.842-31.791 55.777z"/><path fill="' . $c0 . '" d="m935.23 194.377 1.467-.858 32.414 55.417-1.467.858zM789.807 316.424l78.6-.439.012 2.1-78.6.44z"/><path fill="' . $c0 . '" d="m750.097 385.23 38.923-68.288 1.824 1.04-38.923 68.288z"/><path fill="' . $c0 . '" d="m749.974 386.202 1.813-1.06 39.693 67.839-1.813 1.06z"/><path fill="' . $c0 . '" d="m790.607 452.526 78.6-.438.012 2.1-78.6.438z"/><path fill="' . $c0 . '" d="m868.24 452.571 38.923-68.288 1.824 1.04-38.922 68.288z"/><path fill="' . $c0 . '" d="m867.51 317.57 1.812-1.06 39.693 67.84-1.813 1.06z"/></g><circle fill="' . $c0 . '" cx="918.1" cy="214.7" r="3.1"/><circle fill="' . $c0 . '" cx="863.8" cy="287.9" r="3.6"/><circle fill="' . $c0 . '" cx="940.4" cy="328.5" r="2.2"/><circle fill="' . $c0 . '" cx="1015.2" cy="256.4" r="3.1"/><circle fill="' . $c0 . '" cx="1041.7" cy="209.5" r="3.3"/><circle fill="' . $c0 . '" cx="996.5" cy="181.9" r="5.3"/><circle fill="' . $c0 . '" cx="570.7" cy="182.3" r="3.2"/><circle fill="' . $c0 . '" cx="531.4" cy="206.3" r="4.1"/><circle fill="' . $c0 . '" cx="609" cy="271.4" r="2.9"/><circle fill="' . $c0 . '" cx="642.2" cy="177.5" r="3.6"/><circle fill="' . $c0 . '" cx="674.6" cy="177.5" r="3"/><circle fill="' . $c0 . '" cx="656" cy="123.1" r="2.6"/><circle fill="' . $c0 . '" cx="765.5" cy="277.8" r="5.6"/><circle fill="' . $c0 . '" cx="84.3" cy="-18.3" r="7"/><circle fill="' . $c0 . '" cx="81.7" cy="145.4" r="5.3"/><circle fill="' . $c0 . '" cx="18.5" cy=".9" r="5.5"/><circle fill="' . $c0 . '" cx="14.7" cy="117.7" r="2.4"/><circle fill="' . $c0 . '" cx="58.8" cy="51.3" r="1"/><circle fill="' . $c0 . '" cx="21.6" cy="81.3" r="1"/><circle fill="' . $c0 . '" cx="-42.8" cy="61" r="1.1"/><circle fill="' . $c0 . '" cx="-12.3" cy="92.7" r="1.7"/><circle fill="' . $c0 . '" cx="25" cy="147.7" r="1.3"/><circle fill="' . $c0 . '" cx="814.8" cy="200" r="2.7"/><circle fill="' . $c0 . '" cx="864.1" cy="249.1" r="1.3"/><circle fill="' . $c0 . '" cx="828.5" cy="265.3" r="3.1"/><circle fill="' . $c0 . '" cx="737" cy="225.9" r="1.4"/><circle fill="' . $c0 . '" cx="762.8" cy="212.3" r="2.8"/><circle fill="' . $c0 . '" cx="754.1" cy="214.5" r="1.5"/></g></g></svg>';
/*
foreach($b as $n => $clr) {
	$content = str_replace($clr, "' . _D_c" . $n . " . '", $content);
	$content = str_replace(strtoupper($clr), "' . _D_c" . $n . " . '", $content);
}
$content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
die('<pre>' . $content . '</pre>');
*/
header('Access-Control-Allow-Origin: *');
header ('Content-type: image/svg+xml; charset=UTF-8', true);
echo $content;
?>