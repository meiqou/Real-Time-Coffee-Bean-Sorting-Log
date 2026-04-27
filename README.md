# BeanLogic | Real-Time Coffee Bean Sorting Console

BeanLogic is a professional, high-performance web dashboard designed to monitor and manage automated coffee bean sorting systems. 

## Key Features

* **Real-Time Dashboard**: Monitor total batches, quality scores, and accumulated weight with live-updating statistics.
* **Active Sorting Telemetry**: Visualize throughput velocity (g/min) using dynamic line charts powered by Chart.js.
* **Batch History Management**: A searchable, filterable database of all sorting logs with expanding views for deep-data dives.
* **Yield & Efficiency Reports**: Circular mass-balance breakdowns (Grade A vs. Grade B vs. Loss) and overall process efficiency tracking.
* **Quality Standard Reference**: Integrated guide for Export Grade (A), Local Market (B), and Discard classifications.
* **Data Portability**: One-click export functionality for both **CSV** (data analysis) and **PDF** (formal reporting).
* **Adaptive UI**: Includes a native "Night Mode" for low-light industrial environments, built with a mobile-responsive glassmorphism design.

## Technical Stack

* **Frontend**: HTML5, CSS3 (Custom Variables, Flexbox/Grid), JavaScript (ES6+).
* **Charting**: [Chart.js](https://www.chartjs.org/) for real-time data visualization.
* **PDF Generation**: [jsPDF](https://github.com/parallax/jsPDF) & [jsPDF-AutoTable](https://github.com/simonbengtsson/jsPDF-AutoTable).
* **Typography**: Plus Jakarta Sans via Google Fonts.
* **Backend Integration**: Prepared for `fetch_data.php` to sync with SQL-based sorting hardware databases.

## Project Structure

```text
├── index.html          # Main application logic and UI
├── fetch_data.php      # Backend script for SQL/Database synchronization
├── bean logo.png       # Branding asset
└── README.md           # Documentation
