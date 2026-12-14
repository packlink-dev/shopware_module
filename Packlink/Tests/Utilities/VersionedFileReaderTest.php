<?php

namespace Packlink\Tests\Utilities;

use Packlink\Utilities\VersionedFileReader;
use PHPUnit\Framework\TestCase;

/**
 * Class VersionedFileReaderTest
 *
 * @package Packlink\Tests\Utilities
 */
class VersionedFileReaderTest extends TestCase
{
    /**
     * @var string
     */
    private $directory;

    protected function setUp()
    {
        $this->directory = sys_get_temp_dir() . '/packlink-versioned-file-reader-' . uniqid() . '/';
        mkdir($this->directory);
        file_put_contents($this->directory . 'migration.v.1.3.0.php', '<?php return array("1.3.0");');
        file_put_contents($this->directory . 'migration.v.1.10.0.php', '<?php return array("1.10.0");');
        file_put_contents($this->directory . 'migration.v.1.5.2.php', '<?php return array("1.5.2");');
    }

    protected function tearDown()
    {
        foreach (glob($this->directory . '*') as $file) {
            unlink($file);
        }

        rmdir($this->directory);
    }

    public function testReadNextReturnsNullWhenDirectoryDoesNotExist()
    {
        $reader = new VersionedFileReader($this->directory . 'missing/', '1.5.1');

        $this->assertNull($reader->readNext());
    }

    public function testReadNextReturnsNewerFilesInVersionOrder()
    {
        $reader = new VersionedFileReader($this->directory, '1.5.1');

        $this->assertEquals(array('1.5.2'), $reader->readNext());
        $this->assertEquals(array('1.10.0'), $reader->readNext());
        $this->assertNull($reader->readNext());
    }
}
