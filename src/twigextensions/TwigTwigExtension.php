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

use Craft;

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
class TwigTwigExtension extends \Twig_Extension
{
    public function getName()
    {
        return 'Twig';
    }

    public function getFilters()
    {
        return [
            new \Twig_SimpleFilter('decimalcount', [$this, 'decimalCount']),
            new \Twig_SimpleFilter('float', [$this, 'toFloat']),
            new \Twig_SimpleFilter('nl2p', [$this, 'nl2p']),
        ];
    }

    public function getFunctions()
    {
        return [
        ];
    }

    public function toFloat($value)
    {
        $val = filter_var($value, FILTER_VALIDATE_FLOAT);
        if($val){
            return $val;
        }
        return $value;
    }

    public function decimalCount($string)
    {
      if (empty($string)) {
        return 0;
      }
      $count = strlen(substr(strrchr($string, "."), 1));
      return intval($count);
    }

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
}
