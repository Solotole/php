#!/usr/bin/env php
<?php include 'admin.php';

$admin1 = new Admin("Data analysis", ["what if?", "and not"],"Analysis of sales data to determine an easy way in foretelling how to oreder", "new face shop", "Pending", "Analysis Team");

$admin1->updateAdmin("title", "Website Creation");
?>