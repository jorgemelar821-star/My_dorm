(function () {
    const profilePageData = document.getElementById('profilePageData');
    if (!profilePageData) {
        return;
    }

    const profileForm = document.getElementById('ownerProfileForm');
    const saveProfileBtn = document.getElementById('saveProfileBtn');
    const toastContainer = document.getElementById('toastContainer');
    const mapModal = document.getElementById('mapLocationModal');
    const openMapModalBtn = document.getElementById('openMapModalBtn');
    const useSelectedLocationBtn = document.getElementById('useSelectedLocationBtn');
    const locationInput = document.getElementById('location');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const coordinatesPreview = document.getElementById('coordinatesPreview');
    const mapSearchInput = document.getElementById('mapSearchInput');
    const mapApiKey = profilePageData.dataset.mapApiKey;
    const phoneInput = document.getElementById('phone');

    let map;
    let marker;
    let selectedLatLng = null;
    let iti = null;

    const showToast = (message, type = 'success') => {
        const toast = document.createElement('div');
        toast.className = `px-4 py-3 rounded shadow text-white ${type === 'success' ? 'bg-green-600' : 'bg-red-600'}`;
        toast.textContent = message;
        toastContainer.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    };

    const toggleModal = (show) => {
        mapModal.classList.toggle('hidden', !show);
        mapModal.classList.toggle('flex', show);
    };

    const setLoading = (loading) => {
        saveProfileBtn.disabled = loading;
        saveProfileBtn.innerHTML = loading
            ? '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...'
            : 'Save Changes';
    };

    const updateCoordinatesPreview = (lat, lng) => {
        coordinatesPreview.textContent = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
    };

    const buildShareableLocation = (label, lat, lng) => {
        const safeLabel = (label || '').trim();
        const coordinateText = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        return safeLabel ? `${safeLabel} (${coordinateText})` : coordinateText;
    };

    const geocodeLatLng = (geocoder, latLng) => new Promise((resolve) => {
        geocoder.geocode({ location: latLng }, (results, status) => {
            if (status === 'OK' && results && results.length > 0) {
                resolve(results[0]);
                return;
            }
            resolve(null);
        });
    });

    const findNearbyPlace = (placesService, latLng) => new Promise((resolve) => {
        placesService.nearbySearch(
            {
                location: latLng,
                radius: 80,
            },
            (results, status) => {
                if (status === google.maps.places.PlacesServiceStatus.OK && results && results.length > 0) {
                    resolve(results[0]);
                    return;
                }
                resolve(null);
            }
        );
    });

    const loadGoogleMaps = () => {
        if (!mapApiKey) {
            showToast('Google Maps key is missing. Please set GOOGLE_MAPS_API_KEY.', 'error');
            return Promise.reject(new Error('Missing Google Maps API key.'));
        }

        if (window.google && window.google.maps) {
            return Promise.resolve();
        }

        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = `https://maps.googleapis.com/maps/api/js?key=${mapApiKey}&libraries=places`;
            script.async = true;
            script.defer = true;
            script.onload = resolve;
            script.onerror = () => reject(new Error('Failed to load Google Maps.'));
            document.head.appendChild(script);
        });
    };

    const initMap = () => {
        const initialLat = parseFloat(latitudeInput.value || '23.8103');
        const initialLng = parseFloat(longitudeInput.value || '90.4125');
        const initialCenter = { lat: initialLat, lng: initialLng };

        map = new google.maps.Map(document.getElementById('mapCanvas'), {
            center: initialCenter,
            zoom: 14,
        });

        marker = new google.maps.Marker({
            position: initialCenter,
            map,
            draggable: true,
        });

        const geocoder = new google.maps.Geocoder();
        const placesService = new google.maps.places.PlacesService(map);
        const places = new google.maps.places.Autocomplete(mapSearchInput);

        const syncAddress = async (latLng) => {
            const lat = latLng.lat();
            const lng = latLng.lng();
            // Always populate immediately with coordinates.
            locationInput.value = buildShareableLocation('', lat, lng);

            const [geoResult, nearbyPlace] = await Promise.all([
                geocodeLatLng(geocoder, latLng),
                findNearbyPlace(placesService, latLng),
            ]);

            const placeName = nearbyPlace?.name || '';
            const formattedAddress = geoResult?.formatted_address || '';
            const combinedLabel = [placeName, formattedAddress].filter(Boolean).join(' - ');

            if (combinedLabel) {
                locationInput.value = buildShareableLocation(combinedLabel, lat, lng);
                return;
            }

            showToast('Exact place name was not found. Coordinates were added instead.', 'error');
        };

        const setPoint = (latLng, options = {}) => {
            const { fillAddress = true, locationLabel = '', autoCloseModal = false } = options;
            marker.setPosition(latLng);
            map.panTo(latLng);
            selectedLatLng = latLng;
            const lat = latLng.lat();
            const lng = latLng.lng();
            updateCoordinatesPreview(lat, lng);
            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);

            if (locationLabel) {
                locationInput.value = buildShareableLocation(locationLabel, lat, lng);
            }
            if (fillAddress) {
                syncAddress(latLng);
            }
            if (autoCloseModal) {
                toggleModal(false);
            }
        };

        map.addListener('click', (event) => setPoint(event.latLng, { autoCloseModal: true }));
        marker.addListener('dragend', (event) => setPoint(event.latLng, { autoCloseModal: true }));

        places.addListener('place_changed', () => {
            const place = places.getPlace();
            if (!place.geometry || !place.geometry.location) {
                return;
            }
            const label = place.name || place.formatted_address || '';
            setPoint(place.geometry.location, {
                fillAddress: false,
                locationLabel: label,
                autoCloseModal: true,
            });
        });
    };

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', () => toggleModal(false));
    });

    openMapModalBtn?.addEventListener('click', async () => {
        try {
            await loadGoogleMaps();
            if (!map) {
                initMap();
            }
            toggleModal(true);
            google.maps.event.trigger(map, 'resize');
        } catch (error) {
            showToast(error.message, 'error');
        }
    });

    useSelectedLocationBtn?.addEventListener('click', () => {
        if (!selectedLatLng && marker) {
            selectedLatLng = marker.getPosition();
        }
        if (!selectedLatLng) {
            showToast('Please select a location first.', 'error');
            return;
        }
        latitudeInput.value = selectedLatLng.lat().toFixed(7);
        longitudeInput.value = selectedLatLng.lng().toFixed(7);
        updateCoordinatesPreview(selectedLatLng.lat(), selectedLatLng.lng());
        toggleModal(false);
    });

    profileForm?.addEventListener('submit', (event) => {
        if (iti) {
            if (!iti.isValidNumber()) {
                event.preventDefault();
                showToast('Please enter a valid phone number with country code.', 'error');
                return;
            }
            phoneInput.value = iti.getNumber();
        }
        setLoading(true);
    });

    if (phoneInput && window.intlTelInput) {
        iti = window.intlTelInput(phoneInput, {
            initialCountry: 'auto',
            nationalMode: false,
            autoHideDialCode: false,
            formatOnDisplay: true,
            separateDialCode: true,
            geoIpLookup: (callback) => callback('bd'),
            utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js',
        });

        const applyIntlValue = () => {
            if (!iti) {
                return;
            }
            phoneInput.value = iti.getNumber() || phoneInput.value;
        };

        phoneInput.addEventListener('blur', applyIntlValue);
        phoneInput.closest('form')?.addEventListener('submit', applyIntlValue);
    }

    if (profilePageData.dataset.successMessage) {
        showToast(profilePageData.dataset.successMessage, 'success');
    }
    if (profilePageData.dataset.errorMessage) {
        showToast(profilePageData.dataset.errorMessage, 'error');
    }
})();
