<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HashingTest extends TestCase
{
    /**
     * Test hashing and hash verification using hash_hmac() and hash_equals().
     *
     * @return void
     */
    public function testHashingAndVerification()
    {
        // Secret key for HMAC
        $secretKey = 'my-secret-key';

        // Original data
        $data = 'This is the data to be hashed.';

        // Create a hash using hash_hmac
        $hash = hash_hmac('sha256', $data, $secretKey);

        // Ensure the hash is not empty
        $this->assertNotEmpty($hash, 'The generated hash should not be empty.');

        // Create another hash using the same method to verify equality
        $hashToVerify = hash_hmac('sha256', $data, $secretKey);

        // Use hash_equals to verify the hashes are the same
        $this->assertTrue(
            hash_equals($hash, $hashToVerify),
            'The hash verification should pass when both hashes are equal.'
        );

        // Modify the data to ensure the hashes do not match
        $modifiedData = 'This is modified data to test failure.';
        $hashToFail = hash_hmac('sha256', $modifiedData, $secretKey);

        // Use hash_equals to verify the hashes are different
        $this->assertFalse(
            hash_equals($hash, $hashToFail),
            'The hash verification should fail when the hashes are different.'
        );
    }
}
