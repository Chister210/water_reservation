/**
 * API Path Helper for Cross-Device Compatibility
 * 
 * This file fixes the "connection error" issue when accessing the app
 * from different devices on the same network.
 * 
 * Include this script BEFORE any other scripts that make fetch calls.
 * Usage: <script src="../js/api-helper.js"></script>
 */

(function() {
    'use strict';
    
    // Detect the base path dynamically
    const getBasePath = () => {
        const pathname = window.location.pathname;
        // Check if we're in a subdirectory
        if (pathname.includes('/water_reservation/')) {
            return '/water_reservation';
        }
        return '';
    };
    
    // Store the original fetch function
    const originalFetch = window.fetch;
    
    // Override fetch to automatically fix relative PHP paths
    window.fetch = function(url, options) {
        // Convert url to string if it's a Request object
        let urlString = typeof url === 'string' ? url : url.url;
        
        // Fix relative PHP paths
        if (typeof urlString === 'string') {
            // Pattern: ../php/filename.php or php/filename.php
            if (urlString.match(/^\.\.?\/php\//)) {
                const basePath = getBasePath();
                // Remove the ../ or ./ prefix and add base path
                urlString = urlString.replace(/^\.\.\/php\//, `${basePath}/php/`);
                urlString = urlString.replace(/^\.\/php\//, `${basePath}/php/`);
                urlString = urlString.replace(/^php\//, `${basePath}/php/`);
            }
        }
        
        // Call the original fetch with the fixed URL
        return originalFetch.call(this, urlString, options);
    };
    
    // Also provide a helper function for manual use
    window.getApiPath = function(phpFile) {
        const basePath = getBasePath();
        // Remove any leading slashes or ../ from the phpFile
        phpFile = phpFile.replace(/^\.\.\//, '').replace(/^\.\//, '').replace(/^\//, '');
        // If it doesn't start with 'php/', add it
        if (!phpFile.startsWith('php/')) {
            phpFile = 'php/' + phpFile;
        }
        return `${basePath}/${phpFile}`;
    };
    
    console.log('✅ API Helper loaded - Cross-device fetch enabled');
})();
