// Tab switching
function showTab(tabName) {
    // Hide all tabs
    const contents = document.querySelectorAll('.admin-content');
    contents.forEach(content => content.classList.remove('active'));
    
    // Remove active class from all buttons
    const tabs = document.querySelectorAll('.admin-tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Show selected tab
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked button
    const clickedButton = event.target;
    clickedButton.classList.add('active');
}

// Header form submission
document.getElementById('headerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const logoUrl = document.getElementById('logoUrl').value;
    const menuItems = document.getElementById('menuItems').value.split(',').map(item => item.trim());
    
    fetch('api/update_header.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            logo_url: logoUrl,
            menu_items: menuItems
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Header updated successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error updating header');
        console.error('Error:', error);
    });
});

// Banner form submission
document.getElementById('bannerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const bannerData = {
        title: document.getElementById('bannerTitle').value,
        description: document.getElementById('bannerDescription').value,
        image_url: document.getElementById('bannerImageUrl').value,
        link_url: document.getElementById('bannerLinkUrl').value || '#',
        display_order: parseInt(document.getElementById('bannerOrder').value) || 0,
        is_active: 1
    };
    
    fetch('api/add_banner.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(bannerData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Banner added successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error adding banner');
        console.error('Error:', error);
    });
});

// Car form submission
document.getElementById('carForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const carData = {
        name: document.getElementById('carName').value,
        brand: document.getElementById('carBrand').value,
        price: document.getElementById('carPrice').value,
        image_url: document.getElementById('carImageUrl').value,
        car_type: document.getElementById('carType').value,
        is_most_searched: document.getElementById('carMostSearched').checked ? 1 : 0,
        is_latest: document.getElementById('carLatest').checked ? 1 : 0,
        display_order: parseInt(document.getElementById('carOrder').value) || 0
    };
    
    fetch('api/add_car.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(carData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Car added successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error adding car');
        console.error('Error:', error);
    });
});

// Delete banner
function deleteBanner(id) {
    if (confirm('Are you sure you want to delete this banner?')) {
        fetch('api/delete_banner.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Banner deleted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error deleting banner');
            console.error('Error:', error);
        });
    }
}

// Delete car
function deleteCar(id) {
    if (confirm('Are you sure you want to delete this car?')) {
        fetch('api/delete_car.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Car deleted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error deleting car');
            console.error('Error:', error);
        });
    }
}

// Edit banner (simplified - reloads page with edit form)
function editBanner(id) {
    alert('Edit functionality: Please delete and recreate the banner with new details, or implement a full edit form.');
}

// Edit car (simplified - reloads page with edit form)
function editCar(id) {
    alert('Edit functionality: Please delete and recreate the car with new details, or implement a full edit form.');
}

