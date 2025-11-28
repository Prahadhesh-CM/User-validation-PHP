<?php

namespace Utils;

function printHeader(string $text): void
{
    echo "<br><br>"; // space before
    echo "<div style='font-weight:bold;font-size:18px;margin-top:10px;'>
            ============================================<br>
            &nbsp;&nbsp; $text <br>
            ============================================
          </div><br>";
}

function printCheck(string $label, bool $result): void
{
    $status = $result ? '<span style="color:green;font-weight:bold;">✔ VALID</span>'
                      : '<span style="color:red;font-weight:bold;">✘ INVALID</span>';

    echo "<div style='margin-left:25px;font-size:16px;'>
            <b>$label</b> : $status
          </div>";
}
