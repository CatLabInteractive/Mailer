<?php

namespace CatLab\Mailer\Models;

/**
 * A file that travels with a mail, held in memory (a generated calendar
 * file, say). For a file on disk that the mail shows inline, see Image.
 *
 * This package does not limit the type, the size or the number of
 * attachments: the application that builds the mail decides that.
 */
class Attachment
{
	/**
	 * @var string
	 */
	private $filename;

	/**
	 * @var string
	 */
	private $contentType;

	/**
	 * @var string
	 */
	private $content;

	/**
	 * @param string $filename the name the recipient sees
	 * @param string $contentType media type, e.g. text/calendar
	 * @param string $content raw file content (not encoded)
	 */
	public function __construct($filename, $contentType, $content)
	{
		$this->filename = (string)$filename;
		$this->contentType = (string)$contentType;
		$this->content = (string)$content;
	}

	/**
	 * @return string
	 */
	public function getFilename()
	{
		return $this->filename;
	}

	/**
	 * @return string
	 */
	public function getContentType()
	{
		return $this->contentType;
	}

	/**
	 * @return string
	 */
	public function getContent()
	{
		return $this->content;
	}
}
