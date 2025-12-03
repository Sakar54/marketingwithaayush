/**
 * Location Helper - Nepali Address Management
 * Handles cascading dropdowns for Province -> District -> Municipality -> Ward
 */

class LocationHelper {
    constructor(options = {}) {
        this.apiBase = options.apiBase || '/api/v1';
        this.initialized = false;
    }

    // Initialize location dropdowns with custom selectors
    initializeLocationDropdowns(provinceId, districtId, municipalityId, wardId) {
        this.elements = {
            province: document.getElementById(provinceId),
            district: document.getElementById(districtId),
            municipality: document.getElementById(municipalityId),
            ward: document.getElementById(wardId)
        };

        if (!this.elements.province) {
            console.error('Province element not found');
            return;
        }

        this.bindEvents();
        this.loadProvinces();
        this.initialized = true;
    }

    bindEvents() {
        // Province change
        this.elements.province.addEventListener('change', (e) => {
            const provinceId = e.target.value;
            this.onProvinceChange(provinceId);
        });

        // District change
        if (this.elements.district) {
            this.elements.district.addEventListener('change', (e) => {
                const districtId = e.target.value;
                this.onDistrictChange(districtId);
            });
        }

        // Municipality change
        if (this.elements.municipality) {
            this.elements.municipality.addEventListener('change', (e) => {
                const municipalityId = e.target.value;
                this.onMunicipalityChange(municipalityId);
            });
        }
    }

    async loadProvinces() {
        try {
            this.setLoadingState(this.elements.province, true);
            const response = await fetch(`${this.apiBase}/provinces`);
            const data = await response.json();
            
            if (data.success) {
                this.populateSelect(this.elements.province, data.data, {
                    value: 'id',
                    text: 'name_en',
                    placeholder: 'Select Province'
                });
            }
        } catch (error) {
            console.error('Error loading provinces:', error);
        } finally {
            this.setLoadingState(this.elements.province, false);
        }
    }

    async onProvinceChange(provinceId) {
        this.resetSelect(this.elements.district, 'Select District');
        this.resetSelect(this.elements.municipality, 'Select Municipality');
        this.resetSelect(this.elements.ward, 'Select Ward');
        
        if (provinceId) {
            await this.populateDistrictDropdown(this.elements.district, provinceId);
        }
    }

    async populateDistrictDropdown(districtElement, provinceId) {
        if (!districtElement) return;
        
        try {
            this.setLoadingState(districtElement, true);
            const response = await fetch(`${this.apiBase}/provinces/${provinceId}/districts`);
            const data = await response.json();
            
            if (data.success) {
                this.populateSelect(districtElement, data.data, {
                    value: 'id',
                    text: 'name_en',
                    placeholder: 'Select District'
                });
                districtElement.disabled = false;
            }
        } catch (error) {
            console.error('Error loading districts:', error);
        } finally {
            this.setLoadingState(districtElement, false);
        }
    }

    async onDistrictChange(districtId) {
        this.resetSelect(this.elements.municipality, 'Select Municipality');
        this.resetSelect(this.elements.ward, 'Select Ward');
        
        if (districtId) {
            await this.populateMunicipalityDropdown(this.elements.municipality, districtId);
        }
    }

    async populateMunicipalityDropdown(municipalityElement, districtId) {
        if (!municipalityElement) return;
        
        try {
            this.setLoadingState(municipalityElement, true);
            const response = await fetch(`${this.apiBase}/districts/${districtId}/municipalities`);
            const data = await response.json();
            
            if (data.success) {
                this.populateSelect(municipalityElement, data.data, {
                    value: 'id',
                    text: 'name_en',
                    placeholder: 'Select Municipality'
                });
                municipalityElement.disabled = false;
            }
        } catch (error) {
            console.error('Error loading municipalities:', error);
        } finally {
            this.setLoadingState(municipalityElement, false);
        }
    }

    async onMunicipalityChange(municipalityId) {
        this.resetSelect(this.elements.ward, 'Select Ward');
        
        if (municipalityId) {
            await this.populateWardDropdown(this.elements.ward, municipalityId);
        }
    }

    async populateWardDropdown(wardElement, municipalityId) {
        if (!wardElement) return;
        
        try {
            this.setLoadingState(wardElement, true);
            const response = await fetch(`${this.apiBase}/municipalities/${municipalityId}/wards`);
            const data = await response.json();
            
            if (data.success) {
                this.populateSelect(wardElement, data.data, {
                    value: 'id',
                    text: 'ward_number',
                    placeholder: 'Select Ward',
                    prefix: 'Ward '
                });
                wardElement.disabled = false;
            }
        } catch (error) {
            console.error('Error loading wards:', error);
        } finally {
            this.setLoadingState(wardElement, false);
        }
    }

    populateSelect(element, data, options) {
        if (!element) return;

        // Clear existing options
        element.innerHTML = `<option value="">${options.placeholder}</option>`;
        
        // Add new options
        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item[options.value];
            option.textContent = (options.prefix || '') + item[options.text];
            element.appendChild(option);
        });
    }

    resetSelect(element, placeholder) {
        if (element) {
            element.innerHTML = `<option value="">${placeholder}</option>`;
            element.disabled = true;
        }
    }

    setLoadingState(element, isLoading) {
        if (!element) return;
        
        if (isLoading) {
            element.classList.add('dropdown-loading');
            element.disabled = true;
        } else {
            element.classList.remove('dropdown-loading');
        }
    }

    // Utility method to set values (useful for edit forms)
    async setValues(values) {
        if (!this.initialized) {
            console.error('LocationHelper not initialized. Call initializeLocationDropdowns first.');
            return;
        }

        if (values.province_id) {
            this.elements.province.value = values.province_id;
            await this.populateDistrictDropdown(this.elements.district, values.province_id);
            
            if (values.district_id) {
                this.elements.district.value = values.district_id;
                await this.populateMunicipalityDropdown(this.elements.municipality, values.district_id);
                
                if (values.municipality_id) {
                    this.elements.municipality.value = values.municipality_id;
                    await this.populateWardDropdown(this.elements.ward, values.municipality_id);
                    
                    if (values.ward_id) {
                        this.elements.ward.value = values.ward_id;
                    }
                }
            }
        }
    }
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LocationHelper;
}