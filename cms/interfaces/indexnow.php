<?php # Eleanor CMS © 2026 · https://eleanor-cms.com
namespace CMS\Interfaces;

/** Interface for units that provide URI updates for IndexNow notifications */
interface IndexNow
{
	/** Yield URI paths of created, updated, or deleted pages for submission to IndexNow. Previously submitted URIs may
	 * be yielded again when changes occur. Persistent state is preserved between calls and can be modified by
	 * reference. The data must be JSON-serializable because it is stored between calls. The generator receives true
	 * when execution must stop; update the state for the last yielded URI before returning.
	 * @param mixed $data Persistent notification state, or null if not initialized.
	 * @return \Generator<int,string> URI paths relative to the site base URI, without scheme, host, or base path.
	 * @throws \Throwable If URI generation fails. */
	function IndexNow(mixed&$data):\Generator;
}

# Not required here because interface name matches filename.
return IndexNow::class;