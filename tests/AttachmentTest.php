<?php

namespace CatLab\Mailer\Tests;

use CatLab\Mailer\Models\Attachment;
use CatLab\Mailer\Models\Mail;
use PHPUnit\Framework\TestCase;

class AttachmentTest extends TestCase
{
    public function testMailCarriesAttachments()
    {
        $mail = new Mail();
        $this->assertSame([], $mail->getAttachments());

        $a = new Attachment('quiz.ics', 'text/calendar', "BEGIN:VCALENDAR\r\n");
        $this->assertSame($mail, $mail->addAttachment($a));
        $this->assertSame([$a], $mail->getAttachments());

        $this->assertSame('quiz.ics', $a->getFilename());
        $this->assertSame('text/calendar', $a->getContentType());
        $this->assertSame("BEGIN:VCALENDAR\r\n", $a->getContent());
    }
}
