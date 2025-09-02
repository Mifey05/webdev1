<?php
$m = 5;
$nums1 = array(5,3,7,1,2);
asort($nums1);
$n = 5;
$nums2 = array(6,8,4,2,0);
asort($nums2);
$nums1 = array_merge($nums1, $nums2);
asort($nums1);
echo implode(', ', $nums1);
?>