document.addEventListener('DOMContentLoaded', function () {
    // Get the sections and links
    const dashboardContent = document.getElementById('dashboard_content');
    const ordersLink = document.getElementById('order_link');
    const ordersSection = document.querySelector('.order_content');
    const trackingSection = document.getElementById('tracking-section');
    const createOrderSection = document.querySelector('.create_order_content');
    const userContent = document.getElementById('user_content');

    const dashboardLink = document.getElementById('dashboard_link');
    const trackingLink = document.getElementById('track');
    const createOrderLink = document.getElementById('c_order');
    const usersLink = document.getElementById('customers_link'); // This id does not exist in your HTML, make sure to add it if needed

    // Function to hide all sections
    function hideAllSections() {
        dashboardContent.style.display = 'none';
        ordersSection.style.display = 'none';
        trackingSection.style.display = 'none';
        createOrderSection.style.display = 'none';
        if (userContent) { // Check if userContent exists before hiding
            userContent.style.display = 'none';
        }
    }

    // Show orders section
    ordersLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        ordersSection.style.display = 'block';
        ordersLink.classList.add('active');
        dashboardLink.classList.remove('active');
        trackingLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) { // Check if usersLink exists before removing 'active'
            usersLink.classList.remove('active');
        }
    });

    // Show dashboard content
    dashboardLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        dashboardContent.style.display = 'block';
        dashboardLink.classList.add('active');
        ordersLink.classList.remove('active');
        trackingLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show tracking section
    trackingLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        trackingSection.style.display = 'block';
        trackingLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        createOrderLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show create order section
    createOrderLink.addEventListener('click', function (e) {
        e.preventDefault();
        hideAllSections();
        createOrderSection.style.display = 'block';
        createOrderLink.classList.add('active');
        dashboardLink.classList.remove('active');
        ordersLink.classList.remove('active');
        trackingLink.classList.remove('active');
        if (usersLink) {
            usersLink.classList.remove('active');
        }
    });

    // Show users section (only if usersLink exists)
    if (usersLink) {
        usersLink.addEventListener('click', function (e) {
            e.preventDefault();
            hideAllSections();
            userContent.style.display = 'block';
            usersLink.classList.add('active');
            dashboardLink.classList.remove('active');
            ordersLink.classList.remove('active');
            trackingLink.classList.remove('active');
            createOrderLink.classList.remove('active');
        });
    }

    // Modal functionality
    const serviceModal = document.getElementById('serviceModal');
    const closeModal = document.getElementById('closeModal');
    const serviceIframe = document.getElementById('serviceIframe');
    const useServiceBtn = document.getElementById('useServiceBtn');

    console.log('serviceModal:', serviceModal);
    console.log('closeModal:', closeModal);
    console.log('serviceIframe:', serviceIframe);
    console.log('useServiceBtn:', useServiceBtn);

    if (useServiceBtn) {
        useServiceBtn.addEventListener('click', function () {
            console.log('Use Service button clicked');
            serviceModal.style.display = 'block';
            serviceIframe.src = 'path_to_your_service_page.html'; // Set the source of the iframe
        });
    }

    if (closeModal) {
        closeModal.addEventListener('click', function () {
            console.log('Close Modal button clicked');
            serviceModal.style.display = 'none';
            serviceIframe.src = ''; // Clear the iframe source
        });
    }

    // Close the modal if clicked outside of the modal content
    window.addEventListener('click', function (e) {
        if (e.target === serviceModal) {
            console.log('Clicked outside the modal');
            serviceModal.style.display = 'none';
            serviceIframe.src = ''; // Clear the iframe source
        }
    });

    // Set default section to be visible on page load
    hideAllSections();
    dashboardContent.style.display = 'block';
    dashboardLink.classList.add('active');
});
