<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
			alert('hi');
			//Get currenct location
			getLocation();
    });
    function getLocation() 
			{
				if (navigator.geolocation) {
					navigator.geolocation.getCurrentPosition(showPosition,errorCallback,{timeout:10000});
				} else { 
					alert('Geolocation is not supported by this browser.');
				}
			}
			function showPosition(position) 
			{
				var lat = position.coords.latitude;
				var lng = position.coords.longitude;
				alert(lat);
				alert(lng);
			}
			function errorCallback()
			{
				alert('error');
			}
</script>