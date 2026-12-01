# package:fhir.onc.bhp@0.2.0 | example-obs-encounter-example-2 - FHIR R4

## Example Encounter: obs-encounter-example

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
obs-encounter-example-2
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
20005104252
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
OBSENC
"
,

"
display
"
: 
"
observation encounter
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
448951000124107
"
,

"
display
"
: 
"
Admission to observation unit (procedure)
"

}

]
,

"
text
"
: 
"
Observation bed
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
2024-02-02T03:02:00+00:00
"
,

"
end
"
: 
"
2024-02-02T17:00:00+00:00
"

}
,

"
diagnosis
"
: 
[

{

"
condition
"
: 
{

"
reference
"
: 
"
Condition/panic-attack-condition-example-1
"
,

"
display
"
: 
"
Panic Attack
"

}

}

]
,

"
location
"
: 
[

{

"
location
"
: 
{

"
reference
"
: 
"
Location/obs-location-example-1
"
,

"
display
"
: 
"
Hospital bed - OBSERVATION
"

}
,

"
physicalType
"
: 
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
http://terminology.hl7.org/CodeSystem/location-physical-type
"
,

"
code
"
: 
"
wa
"
,

"
display
"
: 
"
Ward
"

}

]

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
2024-02-01T21:02:00+00:00
"
,

"
end
"
: 
"
2024-02-02T03:00:00+00:00
"

}

}

]
,

"
partOf
"
: 
{

"
reference
"
: 
"
Encounter/discharge-encounter-example-3
"
,

"
identifier
"
: 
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
obs-encounter-example-2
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
20005104252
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
OBSENC
"
 />

<
display
value
=
"
observation encounter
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
448951000124107
"
 />

<
display
value
=
"
Admission to observation unit (procedure)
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
Observation bed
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
2024-02-02T03:02:00+00:00
"
 />

<
end
value
=
"
2024-02-02T17:00:00+00:00
"
 />

</
period
>

<
diagnosis
>

<
condition
>

<
reference
value
=
"
Condition/panic-attack-condition-example-1
"
 />

<
display
value
=
"
Panic Attack
"
 />

</
condition
>

</
diagnosis
>

<
location
>

<
location
>

<
reference
value
=
"
Location/obs-location-example-1
"
 />

<
display
value
=
"
Hospital bed - OBSERVATION
"
 />

</
location
>

<
physicalType
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/location-physical-type
"
 />

<
code
value
=
"
wa
"
 />

<
display
value
=
"
Ward
"
 />

</
coding
>

</
physicalType
>

<
period
>

<
start
value
=
"
2024-02-01T21:02:00+00:00
"
 />

<
end
value
=
"
2024-02-02T03:00:00+00:00
"
 />

</
period
>

</
location
>

<
partOf
>

<
reference
value
=
"
Encounter/discharge-encounter-example-3
"
 />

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

</
partOf
>

</
Encounter
>


| | |
| :--- | :--- |
| Encounter.id[0] | obs-encounter-example-2 |
| Encounter.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0 |
| Encounter.identifier[0].use[0] | usual |
| Encounter.identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.identifier[0].value[0] | 20005104252 |
| Encounter.status[0] | finished |
| Encounter.class[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-ActCode |
| Encounter.class[0].code[0] | OBSENC |
| Encounter.class[0].display[0] | observation encounter |
| Encounter.type[0].coding[0].system[0] | http://snomed.info/sct |
| Encounter.type[0].coding[0].code[0] | 448951000124107 |
| Encounter.type[0].coding[0].display[0] | Admission to observation unit (procedure) |
| Encounter.type[0].text[0] | Observation bed |
| Encounter.subject[0].reference[0] | Patient/bh-patient-example |
| Encounter.subject[0].display[0] | James Wolff |
| Encounter.period[0].start[0] | 2024-02-02T03:02:00+00:00 |
| Encounter.period[0].end[0] | 2024-02-02T17:00:00+00:00 |
| Encounter.diagnosis[0].condition[0].reference[0] | Condition/panic-attack-condition-example-1 |
| Encounter.diagnosis[0].condition[0].display[0] | Panic Attack |
| Encounter.location[0].location[0].reference[0] | Location/obs-location-example-1 |
| Encounter.location[0].location[0].display[0] | Hospital bed - OBSERVATION |
| Encounter.location[0].physicalType[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/location-physical-type |
| Encounter.location[0].physicalType[0].coding[0].code[0] | wa |
| Encounter.location[0].physicalType[0].coding[0].display[0] | Ward |
| Encounter.location[0].period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.location[0].period[0].end[0] | 2024-02-02T03:00:00+00:00 |
| Encounter.partOf[0].reference[0] | Encounter/discharge-encounter-example-3 |
| Encounter.partOf[0].identifier[0].use[0] | usual |
| Encounter.partOf[0].identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.partOf[0].identifier[0].value[0] | 40005104253 |

