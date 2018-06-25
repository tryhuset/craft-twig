<?php

use apt\twig\twigextensions\TwigTwigExtension as TwigExtension;

class TwigTwigExtensionTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @test
     * @dataProvider decimalProvider
     */
    public function decimalcount_should_return_correct_count($decimalcount, $decimalnumber)
    {
        $extension = new TwigExtension;
        $this->assertEquals(
          $decimalcount,
          $extension->decimalCount($decimalnumber)
        );
    }

    /**
     * @test
     */
    public function nl2p_should_return_text_in_paragraphs()
    {
        $extension = new TwigExtension;
        $this->assertEquals(
          "<p>Hei på</p><p>deg</p>",
          $extension->nl2p("Hei på\ndeg")
        );
    }

    /**
     * @test
     */
    public function float_should_return_float()
    {
        $extension = new TwigExtension;
        $this->assertEquals(
          3.14,
          $extension->toFloat("3.14")
        );
    }

    /**
     * @test
     */
    public function string_should_be_abbreviated()
    {
        $extension = new TwigExtension;
        $this->assertEquals(
          "Det var en mørk og …",
          $extension->abbreviateWords(
            "Det var en mørk og stormfull aften. Den røde baron og hans trofaste Sopwith camel..",
            24
          )
        );
    }

    public function decimalProvider()
    {
        return [
          [0, 222],
          [1, 2.2],
          [2, 2.22],
          [3, 2.223],
          [4, 2.2255],
        ];
    }

}
