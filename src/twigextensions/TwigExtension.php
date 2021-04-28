<?php
/**
 * Twig plugin for Craft CMS 3.x
 *
 * Extend Twig
 *
 * @link      https://apt.no
 * @copyright Copyright (c) 2018 apt
 */

namespace apt\twig\twigextensions;

use apt\twig\Twig;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigTest;

/**
 * Twig can be extended in many ways; you can add extra tags, filters, tests, operators,
 * global variables, and functions. You can even extend the parser itself with
 * node visitors.
 *
 * http://twig.sensiolabs.org/doc/advanced.html
 *
 * @author    apt
 * @package   Twig
 * @since     1.0.0
 */
class TwigExtension extends AbstractExtension
{
    public function getName()
    {
        return 'Twig';
    }

    public function getFilters()
    {
        return [
            new TwigFilter('js_attribute', [$this, 'jsAttribute']),
            new TwigFilter('decimalcount', [$this, 'decimalCount']),
            new TwigFilter('float', [$this, 'toFloat']),
            new TwigFilter('nl2p', [$this, 'nl2p'], ['is_safe' => ['html']]),
            new TwigFilter('word_abbr', [$this, 'abbreviateWords']),
        ];
    }

    public function getFunctions()
    {
        return [
        ];
    }


    /**
     * JSON encodes array and wrap result in soft brackets. It makes it easier to send json-data as props in web components.
     *
     * @param  array $var array
     * @return void
     */
    public function jsAttribute($var)
    {
        $json = json_encode($var);
        return "{{$json}}";
    }

    /**
     * Cast value to float
     *
     * @param  mixed $value
     * @return float
     */
    public function toFloat($value)
    {
        $val = filter_var($value, FILTER_VALIDATE_FLOAT);
        if($val){
            return $val;
        }
        return $value;
    }


    /**
     * Returns number of decimals
     *
     * @param  mixed $string
     * @return integer
     */
    public function decimalCount($string)
    {
      if (empty($string)) {
        return 0;
      }
      $count = strlen(substr(strrchr($string, "."), 1));
      return intval($count);
    }


    /**
     * Split string on new lines and wrap each part in p-tags.
     *
     * @param  mixed $str
     * @return void
     */
    public function nl2p($str)
    {
        $arr=explode("\n",$str);
        $out='';

        for($i=0;$i<count($arr);$i++) {
            if(strlen(trim($arr[$i]))>0)
                $out.='<p>'.trim($arr[$i]).'</p>';
        }
        return $out;
    }



    /**
     * Shorten a text to the last whole word and add ellipsis to the end.
     *
     * @param  string $string
     * @param  integer $charcount
     * @param  string $ellipsis
     * @return void
     */
    public function abbreviateWords($string, $charcount, $ellipsis = ' …')
    {
        if (strlen($string) <= $charcount) {
            return trim($string);
        }
        $strings = explode(' ', $string);
        $result = '';
        if (empty($strings) == false) {
            foreach ($strings as $word) {
                if (strlen("$result $word") > $charcount) {
                    break;
                }
                $result .= " $word";
            }
            if (strlen($string) > strlen($result)) {
                $result .= $ellipsis;
            }
            return trim($result);
        }
        return trim($string);
    }
}
