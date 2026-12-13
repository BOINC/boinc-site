<?php

// This file is part of BOINC.
// https://boinc.berkeley.edu
// Copyright (C) 2026 University of California
//
// BOINC is free software; you can redistribute it and/or modify it
// under the terms of the GNU Lesser General Public License
// as published by the Free Software Foundation,
// either version 3 of the License, or (at your option) any later version.
//
// BOINC is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
// See the GNU Lesser General Public License for more details.
//
// You should have received a copy of the GNU Lesser General Public License
// along with BOINC.  If not, see <http://www.gnu.org/licenses/>.

require_once('../inc/util.inc');

function main() {
    page_head('What projects do we list?');
    text_start();
    echo "
<p>
BOINC is open-source software.
Anyone can create a BOINC computing project.
We (the BOINC team) maintain a list of 'vetted' projects.
This list is <a href=https://boinc.berkeley.edu/projects.php>on our web site</a>
and is also used in the BOINC Manager's 'Attach project' dialog.
<p>
We vet most but not all projects.
Some of the factors are:

<h2>Requirements</h2>
<p>
The project web site must say:
<ul>
<li> What specific computing is being done?
<li> What are the goals of this computing?
<li> What will be done with the computational results?  Who owns them?
<li> What organization or individuals operate the project?
</ul>
<p>
We are skeptical.
If the project's web site doesn't convince us, we may ask to interview
its admins in order to verify these things.
<p>
<h2>Pluses</h2>
<p>
We're more likely to vet a project if:
<ul>
<li> Its goals contribute to the public good in some way.
<li> Its admins know and follow computer security best practices,
including BOINC's security mechanisms.
<li> Its admins actively participate in the project's message boards.
<li> Its staff have demonstrated expertise (e.g. research publications)
in the area of computing.
</ul>

<h2>AI-generated applications</h2>
<ul>
<li> Applications can be developed using AI,
as long as the developers are experienced programmers,
and they inspect and understand the code.
You'll need to convince us of this.
</ul>

<h2>Non-factors</h2>
<ul>
<li> Projects can be operated by for-profit companies or by individuals.
<li> Applications don't have to be open-source.

</ul>
    ";
    text_end();
    page_tail();
}

main();
?>
