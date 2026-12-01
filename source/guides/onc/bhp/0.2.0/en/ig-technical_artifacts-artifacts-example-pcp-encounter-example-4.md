# package:fhir.onc.bhp@0.2.0 | example-pcp-encounter-example-4 - FHIR R4

## Example Encounter: pcp-encounter-example

{

"
resourceType
"
: 
"
Encounter
"
,

"
id
"
: 
"
pcp-encounter-example-4
"
,

"
meta
"
: 
{

"
profile
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0
"

]

}
,

"
identifier
"
: 
[

{

"
use
"
: 
"
usual
"
,

"
system
"
: 
"
urn:oid:2.16.840.1.113883.19.5.1.698.8
"
,

"
value
"
: 
"
40005104253
"

}

]
,

"
status
"
: 
"
finished
"
,

"
class
"
: 
{

"
system
"
: 
"
http://terminology.hl7.org/CodeSystem/v3-ActCode
"
,

"
code
"
: 
"
AMB
"
,

"
display
"
: 
"
ambulatory
"

}
,

"
type
"
: 
[

{

"
coding
"
: 
[

{

"
system
"
: 
"
http://snomed.info/sct
"
,

"
code
"
: 
"
737470001
"
,

"
display
"
: 
"
Primary care management (procedure)
"

}

]
,

"
text
"
: 
"
Primary care encounter
"

}

]
,

"
subject
"
: 
{

"
reference
"
: 
"
Patient/bh-patient-example
"
,

"
display
"
: 
"
James Wolff
"

}
,

"
period
"
: 
{

"
start
"
: 
"
2024-02-15T17:02:00+00:00
"
,

"
end
"
: 
"
2024-02-15T17:32:00+00:00
"

}

}

<
Encounter
xmlns
=
"
http://hl7.org/fhir
"
>

<
id
value
=
"
pcp-encounter-example-4
"
 />

<
meta
>

<
profile
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0
"
 />

</
meta
>

<
identifier
>

<
use
value
=
"
usual
"
 />

<
system
value
=
"
urn:oid:2.16.840.1.113883.19.5.1.698.8
"
 />

<
value
value
=
"
40005104253
"
 />

</
identifier
>

<
status
value
=
"
finished
"
 />

<
class
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/v3-ActCode
"
 />

<
code
value
=
"
AMB
"
 />

<
display
value
=
"
ambulatory
"
 />

</
class
>

<
type
>

<
coding
>

<
system
value
=
"
http://snomed.info/sct
"
 />

<
code
value
=
"
737470001
"
 />

<
display
value
=
"
Primary care management (procedure)
"
 />

</
coding
>

<
text
value
=
"
Primary care encounter
"
 />

</
type
>

<
subject
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

<
display
value
=
"
James Wolff
"
 />

</
subject
>

<
period
>

<
start
value
=
"
2024-02-15T17:02:00+00:00
"
 />

<
end
value
=
"
2024-02-15T17:32:00+00:00
"
 />

</
period
>

</
Encounter
>


| | |
| :--- | :--- |
| Encounter.id[0] | pcp-encounter-example-4 |
| Encounter.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0 |
| Encounter.identifier[0].use[0] | usual |
| Encounter.identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.identifier[0].value[0] | 40005104253 |
| Encounter.status[0] | finished |
| Encounter.class[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-ActCode |
| Encounter.class[0].code[0] | AMB |
| Encounter.class[0].display[0] | ambulatory |
| Encounter.type[0].coding[0].system[0] | http://snomed.info/sct |
| Encounter.type[0].coding[0].code[0] | 737470001 |
| Encounter.type[0].coding[0].display[0] | Primary care management (procedure) |
| Encounter.type[0].text[0] | Primary care encounter |
| Encounter.subject[0].reference[0] | Patient/bh-patient-example |
| Encounter.subject[0].display[0] | James Wolff |
| Encounter.period[0].start[0] | 2024-02-15T17:02:00+00:00 |
| Encounter.period[0].end[0] | 2024-02-15T17:32:00+00:00 |

