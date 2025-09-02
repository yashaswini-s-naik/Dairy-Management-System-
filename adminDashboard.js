function logout() {
    window.location.href = 'accountOptions.html'; // Redirect to login page
}

function registerNewUser() {
    window.location.href = 'registerNewuser.html'; // Replace with actual URL
}

function viewUsers() {
    window.location.href = 'viewUser.html'; // Replace with actual URL
}

function updateMilkPrice() {
    window.location.href = 'updateMilkprice.html'; // Replace with actual URL
}
function milkEntry() {
    window.location.href = 'milkEntry.html'; // Replace with actual URL for milk entry
}

function viewReport() {
    window.location.href = 'report.html'; // Replace with actual URL for viewing reports
}


function saveMilkRate() {
    var milkRate = document.getElementById('milkRate').value;

    if (milkRate === '') {
        alert('Please enter a milk price!');
        return;
    }

    if (isNaN(milkRate) || milkRate <= 0) {
        alert('Please enter a valid milk price in rupees!');
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "updateMilkPrice.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                document.getElementById('milkRate').value = milkRate;
                document.getElementById('deleteRate').style.display = 'inline';
                alert('Milk rate is ₹' + milkRate);
            } else {
                alert(response.message);
            }
        }
    };
    xhr.send("milkRate=" + milkRate);
}

function deleteMilkRate() {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "deleteMilkRate.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                document.getElementById('milkRate').value = '';
                document.getElementById('deleteRate').style.display = 'none';
                alert('Milk rate deleted successfully');
            } else {
                alert(response.message);
            }
        }
    };
    xhr.send();
}
