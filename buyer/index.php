<h2>Search Products</h2>
<input type="text" id="search" placeholder="Type product name...">
<div id="results"></div>

<script>
document.getElementById('search').addEventListener('keyup', function(){
    let query = this.value;
    if(query.length > 0){
        fetch('search_ajax.php?q='+query)
        .then(res => res.text())
        .then(data => {
            document.getElementById('results').innerHTML = data;
        });
    } else {
        document.getElementById('results').innerHTML = '';
    }
});
</script>
