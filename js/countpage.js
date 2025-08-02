document.addEventListener("DOMContentLoaded", function() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "{% url 'get_count' %}", true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                var count = JSON.parse(xhr.responseText).count;
                document.getElementById("countValue").innerText = count;
            } else {
                console.error('Request failed with status code:', xhr.status);
            }
        }
    };
    xhr.send();
});
