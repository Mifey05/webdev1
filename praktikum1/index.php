<?php
$nums1 = array();
$nums2 = array();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>praktikum1</title>
</head>
<body>
    <?php $nums1 = array(1,2,3);
        $nums2 = array(2,5,6);?>
    <p>Example 1:<br>nums1 = [<?php echo implode(', ', $nums1); ?>, 0, 0, 0]<br>
    nums2 = [<?php echo implode(', ', $nums2); ?>]<br>
    output = [<?php $nums1 = array_merge($nums1, $nums2); asort($nums1); echo implode(', ', $nums1); ?>]<br><br></p>
    <?php $nums1 = array(1);
        $nums2 = array();?>
    <p>Example 2:<br>nums1 = [<?php echo implode(', ', $nums1); ?>]<br>
    nums2 = [<?php echo implode(', ', $nums2); ?>]<br>
    output = [<?php $nums1 = array_merge($nums1, $nums2); asort($nums1); echo implode(', ', $nums1); ?>]<br><br></p>
    <?php $nums1 = array();
        $nums2 = array(1);?>
    <p>Example 3:<br>nums1 = [<?php echo implode(', ', $nums1); ?>0]<br>
    nums2 = [<?php echo implode(', ', $nums2); ?>]<br>
    output = [<?php $nums1 = array_merge($nums1, $nums2); asort($nums1); echo implode(', ', $nums1); ?>]<br><br></p>
</body>
</html>