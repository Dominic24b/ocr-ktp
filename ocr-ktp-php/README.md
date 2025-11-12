# OCR KTP PHP Project

This project is a web application for uploading and processing KTP (Kartu Tanda Penduduk) documents using Optical Character Recognition (OCR). The application allows users to upload their KTP documents, which are then processed to extract relevant information such as NIK (Nomor Induk Kependudukan) and name.

## Project Structure

The project is organized as follows:

```
ocr-ktp-php
├── public
│   ├── index.php            # Main entry point for the application
│   ├── upload.php           # Handles file upload and processing
│   ├── results.php          # Displays OCR results
│   └── assets
│       ├── css
│       │   └── styles.css   # CSS styles for the application
│       └── js
│           └── app.js       # JavaScript for client-side functionality
├── src
│   ├── Controller
│   │   └── UploadController.php  # Manages the upload process
│   ├── Service
│   │   ├── OcrService.php        # Communicates with the OCR API
│   │   └── StorageService.php     # Manages file storage operations
│   ├── View
│   │   └── templates.php          # Renders HTML templates
│   └── bootstrap.php              # Initializes the application
├── uploads
│   └── .gitkeep                   # Keeps the uploads directory tracked by Git
├── tests
│   └── UploadTest.php             # Unit tests for the upload functionality
├── composer.json                   # Composer configuration file
├── .env.example                    # Template for environment variables
├── .gitignore                      # Specifies files to ignore by Git
└── README.md                       # Project documentation
```

## Installation

1. Clone the repository:
   ```
   git clone <repository-url>
   ```

2. Navigate to the project directory:
   ```
   cd ocr-ktp-php
   ```

3. Install dependencies using Composer:
   ```
   composer install
   ```

4. Set up your environment variables by copying `.env.example` to `.env` and updating the values as needed.

## Usage

1. Start a local server (e.g., using PHP's built-in server):
   ```
   php -S localhost:8000 -t public
   ```

2. Open your web browser and navigate to `http://localhost:8000`.

3. Use the upload form to select and upload your KTP document.

4. After processing, the results will be displayed on the results page.

## Contributing

Contributions are welcome! Please open an issue or submit a pull request for any improvements or bug fixes.

## License

This project is licensed under the MIT License. See the LICENSE file for more details.