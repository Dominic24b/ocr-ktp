<?php
use PHPUnit\Framework\TestCase;

class UploadTest extends TestCase
{
    protected function setUp(): void
    {
        // Set up any necessary preconditions for the tests
    }

    public function testFileUploadSuccess()
    {
        // Simulate a successful file upload
        $_FILES['ktp'] = [
            'name' => 'test_ktp.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => '/path/to/tmp/test_ktp.jpg',
            'error' => UPLOAD_ERR_OK,
            'size' => 123456,
        ];

        // Call the upload function (assuming it's in a class called UploadController)
        $controller = new \App\Controller\UploadController();
        $result = $controller->upload();

        // Assert that the upload was successful
        $this->assertTrue($result['success']);
        $this->assertNotEmpty($result['data']);
    }

    public function testFileUploadFailure()
    {
        // Simulate a failed file upload
        $_FILES['ktp'] = [
            'name' => 'test_ktp.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => '',
            'error' => UPLOAD_ERR_NO_FILE,
            'size' => 0,
        ];

        // Call the upload function
        $controller = new \App\Controller\UploadController();
        $result = $controller->upload();

        // Assert that the upload failed
        $this->assertFalse($result['success']);
        $this->assertEquals('Tidak ada file yang dipilih.', $result['error']);
    }

    public function testInvalidFileType()
    {
        // Simulate an invalid file type upload
        $_FILES['ktp'] = [
            'name' => 'test_ktp.txt',
            'type' => 'text/plain',
            'tmp_name' => '/path/to/tmp/test_ktp.txt',
            'error' => UPLOAD_ERR_OK,
            'size' => 123456,
        ];

        // Call the upload function
        $controller = new \App\Controller\UploadController();
        $result = $controller->upload();

        // Assert that the upload failed due to invalid file type
        $this->assertFalse($result['success']);
        $this->assertEquals('Tipe file tidak didukung. Gunakan JPG/PNG/WEBP atau PDF.', $result['error']);
    }

    protected function tearDown(): void
    {
        // Clean up after tests
    }
}
?>