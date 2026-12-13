<?php

namespace App\Briefs;

use RuntimeException;

/** Der Brief konnte nicht erzeugt werden; die Meldung ist für Nutzer formuliert. */
class BriefGenerationFailed extends RuntimeException {}
