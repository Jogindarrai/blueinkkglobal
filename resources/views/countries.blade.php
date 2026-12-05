@extends('layouts.app')
@section('title', 'Trademark Registration by Country | Blue Inkk Global')
@section('meta_description', 'Explore trademark registration requirements, procedures, fees and timelines across countries with Blue Inkk Global.')
@section('content')
{{-- =========================================================
     HERO SECTION
========================================================= --}}
<section class="countries-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            {{-- Hero content --}}
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb countries-breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> Trademark Registration by Country </li>
                    </ol>
                </nav>
                <span class="countries-hero-label">
                    Global Trademark Services
                </span>
                <h1>
                    Trademark Registration by Country
                </h1>
                <p class="countries-hero-description">
                    Explore country-specific trademark registration
                    requirements, filing procedures, government fees,
                    timelines, renewal rules and local agent requirements.
                </p>

                {{-- Highlighted country search --}}
                <div class="countries-hero-search">
                    <x-country-search input-id="heroCountrySearch" />

                </div>

            </div>
            {{-- Country count --}}
            <div class="col-lg-4">
                {{-- =========================================================
     HERO RIGHT SIDE — CTA + COUNTRY COUNT
========================================================= --}}

                <div class="countries-hero-sidebar">

                    {{-- Countries available card --}}
                    <div class="countries-available-card">

                        <span class="countries-available-icon">
                            <i class="bi bi-globe2"></i>
                        </span>

                        <div class="countries-available-content">

                            <strong>
                                {{ $countries->count() }}
                            </strong>

                            <h4>
                                Countries Available
                            </h4>

                            <p>
                                Country-specific trademark filing support
                            </p>

                        </div>

                    </div>

                    {{-- Vertical consultation CTA --}}
                    <div class="country-consultation-card">
                        {{-- Decorative background --}}
                        <span class="consultation-shape consultation-shape-one"></span>
                        <span class="consultation-shape consultation-shape-two"></span>

                        <div class="consultation-card-content">

                            {{-- Illustration --}}
                            <div class="consultation-image">
                                <img
                                    src="{{ asset('images/country-consultation.webp') }}"
                                    alt="Global trademark consultation">
                            </div>

                            <span class="consultation-label">
                                Need Assistance?
                            </span>

                            <h3>
                                Not Sure Where to Register Your Trademark?
                            </h3>

                            <p>
                                Speak with our IP professionals for country-specific trademark
                                filing guidance.
                            </p>

                            <button
                                type="button"
                                class="consultation-cta-button"
                                data-bs-toggle="modal"
                                data-bs-target="#enquiryModal">
                                Talk to an IP Expert

                                <i class="bi bi-arrow-right"></i>
                            </button>

                        </div>

                    </div>



                </div>

                {{-- =========================================================
     HERO RIGHT SIDE END
========================================================= --}}
            </div>
        </div>

    </div>
</section>
{{-- =========================================================
     COUNTRY FLAG SLIDER SECTION START
========================================================= --}}

@php
    /*
    |--------------------------------------------------------------------------
    | Keep India First
    |--------------------------------------------------------------------------
    | India appears first. Remaining countries follow alphabetically.
    */
    $sliderCountries = collect($countries)
        ->sort(function ($firstCountry, $secondCountry) {
            $firstIsIndia = strcasecmp(
                trim($firstCountry->country_name),
                'India'
            ) === 0;

            $secondIsIndia = strcasecmp(
                trim($secondCountry->country_name),
                'India'
            ) === 0;

            if ($firstIsIndia && ! $secondIsIndia) {
                return -1;
            }

            if (! $firstIsIndia && $secondIsIndia) {
                return 1;
            }

            return strcasecmp(
                $firstCountry->country_name,
                $secondCountry->country_name
            );
        })
        ->values();
@endphp

@if($sliderCountries->isNotEmpty())
<section class="country-slider-section">
    <div class="container">

        {{-- Section description --}}
        <div class="country-slider-header">
            <p>
                Select a country to view its trademark registration
                requirements, procedures, fees and timelines.
            </p>
        </div>

        {{-- Country slider --}}
        <div
            class="splide country-flags-slider"
            aria-label="Trademark registration countries">

            <div class="splide__track">
                <ul class="splide__list">

                    @foreach($sliderCountries as $country)
                        <li class="splide__slide">
                            <a
                                href="{{ route('country.show', [
                                    'slug' => $country->slug,
                                ]) }}"
                                class="country-slider-card">

                                {{-- Country flag or globe fallback --}}
                                <span class="country-slider-flag-wrapper">
                                    @if(filled($country->country_flag))
                                        <span
                                            class="fi fi-{{ strtolower($country->country_flag) }} country-slider-flag"
                                            role="img"
                                            aria-label="{{ $country->country_name }} flag">
                                        </span>
                                    @else
                                        <span
                                            class="country-slider-fallback"
                                            role="img"
                                            aria-label="{{ $country->country_name }} icon">
                                            <i class="bi bi-globe2"></i>
                                        </span>
                                    @endif
                                </span>

                                {{-- Country name --}}
                                <strong>
                                    {{ $country->country_name }}
                                </strong>

                                <small>
                                    Trademark Registration
                                </small>
                            </a>
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>

    </div>
</section>
@endif

{{-- =========================================================
     COUNTRY FLAG SLIDER SECTION END
========================================================= --}}

{{-- =========================================================
     COUNTRY FLAG SLIDER SECTION END
========================================================= --}}
{{-- =========================================================
     COUNTRY DIRECTORY
========================================================= --}}

@php
    /*
    |--------------------------------------------------------------------------
    | Keep India First
    |--------------------------------------------------------------------------
    | India will always appear first. Remaining countries will be sorted
    | alphabetically by country name.
    */
    $sortedCountries = collect($countries)
        ->sort(function ($firstCountry, $secondCountry) {
            $firstIsIndia = strcasecmp(
                trim($firstCountry->country_name),
                'India'
            ) === 0;

            $secondIsIndia = strcasecmp(
                trim($secondCountry->country_name),
                'India'
            ) === 0;

            if ($firstIsIndia && ! $secondIsIndia) {
                return -1;
            }

            if (! $firstIsIndia && $secondIsIndia) {
                return 1;
            }

            return strcasecmp(
                $firstCountry->country_name,
                $secondCountry->country_name
            );
        })
        ->values();
@endphp

<section class="countries-directory-section">
    <div class="container">

        {{-- Dynamic region filters --}}
        <div
            class="country-region-filters"
            aria-label="Filter countries by region">

            <button
                type="button"
                class="country-filter-btn active"
                data-region="all"
                aria-pressed="true">
                All Countries
            </button>

            @foreach($regions as $regionKey => $regionLabel)
                <button
                    type="button"
                    class="country-filter-btn"
                    data-region="{{ $regionKey }}"
                    aria-pressed="false">
                    {{ $regionLabel }}
                </button>
            @endforeach
        </div>

        {{-- Result count --}}
        <div class="countries-results-bar">
            <p>
                Showing

                <strong id="visibleCountryCount">
                    {{ $sortedCountries->count() }}
                </strong>

                <span id="visibleCountryLabel">
                    {{ $sortedCountries->count() === 1 ? 'country' : 'countries' }}
                </span>
            </p>
        </div>

        {{-- Country cards --}}
        <div class="row g-3" id="countriesGrid">

            @foreach($sortedCountries as $country)
                <div
                    class="col-xl-3 col-lg-4 col-md-6 country-column"
                    data-name="{{ strtolower($country->country_name) }}"
                    data-region="{{ $country->menu_region }}">

                    <a
                        href="{{ route('country.show', [
                            'slug' => $country->slug,
                        ]) }}"
                        class="country-directory-card">

                        {{-- Country flag or fallback globe --}}
                        <span class="country-directory-flag">
                            @if(filled($country->country_flag))
                                <span
                                    class="fi fi-{{ strtolower($country->country_flag) }} country-flag"
                                    role="img"
                                    aria-label="{{ $country->country_name }} flag">
                                </span>
                            @else
                                <span
                                    class="country-flag-fallback"
                                    role="img"
                                    aria-label="{{ $country->country_name }} icon">
                                    <i class="bi bi-globe2"></i>
                                </span>
                            @endif
                        </span>

                        {{-- Country information --}}
                        <span class="country-directory-content">
                            <strong>{{ $country->country_name }}</strong>
                            <small>Trademark Registration</small>
                        </span>

                        {{-- Card arrow --}}
                        <span class="country-directory-arrow">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Empty result --}}
        <div
            class="countries-empty-state"
            id="countriesEmptyState"
            hidden>

            <span>
                <i class="bi bi-search"></i>
            </span>

            <h3>No country found</h3>

            <p>
                Try another country name or select a different region.
            </p>
        </div>

    </div>
</section>
{{-- =========================================================
     FINAL CTA
========================================================= --}}
<section class="countries-cta-section">
    <div class="container">
        <div class="countries-cta">

            <div class="countries-cta-content">

                <span class="countries-cta-icon">
                    <i class="bi bi-chat-dots"></i>
                </span>

                <div>

                    <h2>
                        Can’t Find the Country You Need?
                    </h2>

                    <p>
                        Write to us at

                        <a href="mailto:ipr@blueinkkglobal.com">
                            ipr@blueinkkglobal.com
                        </a>

                        or fill out our enquiry form and our team will
                        guide you.
                    </p>

                </div>

            </div>

            <button
                type="button"
                class="countries-cta-btn"
                data-bs-toggle="modal"
                data-bs-target="#enquiryModal">
                Connect With Us
                <i class="bi bi-arrow-right"></i>
            </button>

        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('heroCountrySearch');
        const filterButtons = document.querySelectorAll('.country-filter-btn');
        const countryColumns = document.querySelectorAll('.country-column');
        const visibleCount = document.getElementById('visibleCountryCount');
        const visibleLabel = document.getElementById('visibleCountryLabel');
        const emptyState = document.getElementById('countriesEmptyState');

        let selectedRegion = 'all';

        function filterCountries() {
            const searchValue = searchInput ?
                searchInput.value.trim().toLowerCase() :
                '';

            let count = 0;

            countryColumns.forEach(function(column) {
                const countryName = (
                    column.dataset.name || ''
                ).toLowerCase();

                const countryRegion = (
                    column.dataset.region || ''
                ).toLowerCase();

                const matchesSearch =
                    searchValue === '' ||
                    countryName.includes(searchValue);

                const matchesRegion =
                    selectedRegion === 'all' ||
                    countryRegion === selectedRegion;

                const shouldShow = matchesSearch && matchesRegion;

                column.hidden = !shouldShow;

                if (shouldShow) {
                    count++;
                }
            });

            if (visibleCount) {
                visibleCount.textContent = count;
            }

            if (visibleLabel) {
                visibleLabel.textContent =
                    count === 1 ? 'country' : 'countries';
            }

            if (emptyState) {
                emptyState.hidden = count !== 0;
            }
        }

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                selectedRegion = (
                    button.dataset.region || 'all'
                ).toLowerCase();

                filterButtons.forEach(function(item) {
                    item.classList.remove('active');
                    item.setAttribute('aria-pressed', 'false');
                });

                button.classList.add('active');
                button.setAttribute('aria-pressed', 'true');

                filterCountries();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterCountries);
            searchInput.addEventListener('search', filterCountries);
        }

        filterCountries();
    });
</script>
@endsection