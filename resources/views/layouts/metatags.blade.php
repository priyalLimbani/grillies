<?php

$page=metataggetpath();

if ($page=='/') {
	$title='Grillies - Eat fresh from the Grill';
	$description='Looking for a quick bite or planning a get together, look no further, we have got you covered with delicious food like we have been doing for others for many years now.';
}

else if ($page=='deals') {
	$title='Deals - Grillies';
	$description='Feeling hungry? Find exciting new deals, free items and delicious combos on your favorite dishes at Grillies.';
}

else if ($page=='phoneorder') {
	$title='Phone order - Grillies';
	$description=' Delicious food is just one quick phone call away. Call us now to get your next meal delivered right at the comfort of your home';
}

else if ($page=='order-online') {
	$title='Order Online - Grillies';
	$description='Customize your meal to any extent with our online order system and get it delivered hot & fresh at your home for that next meal.';
}
else if ($page=='feedback') {
	$title='Feedback - Grillies';
	$description='To get better everyday we look forward to hear what our customers have to say about us and our food. ';
}
else if ($page=='login') {
	$title='Login - Grillies';
	$description='Sign up to order delicious food online and pick it up or get it delivered at the comfort of your home.';
}

else{
  $title='Grillies - Eat fresh from the Grill';
	$description='Looking for a quick bite or planning a get together, look no further, we have got you covered with delicious food like we have been doing for others for many years now.';
}

?>

<title>{{$title}}</title>
<meta name='description' content='{{$description}}'/>
<meta name="google-site-verification" content="dxWemmI6Bzk5F6uUo21bexgYLJ2HJOcw9URP8j6cRzg" />
