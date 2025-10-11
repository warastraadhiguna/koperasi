<?php

function DateFormatStandar($date)
{
    return \Carbon\Carbon::parse($date)->isoFormat("DD MMMM YYYY");
}
function DateFormat($date, $format)
{
    return \Carbon\Carbon::parse($date)->isoFormat($format);
}

function DateConvert($date)
{
    return \Carbon\Carbon::parse($date);
}
