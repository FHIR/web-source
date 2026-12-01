# package:fhir.onc.bhp@0.2.0 | example-discharge-encounter-example-3 - FHIR R4

## Example Encounter: discharge-encounter-example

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
discharge-encounter-example-3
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
2024-02-01T21:02:00+00:00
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
,

"
rank
"
: 
1

}
,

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
Condition/chest-pain-condition-example-1
"
,

"
display
"
: 
"
Chest Pain
"

}
,

"
rank
"
: 
2

}
,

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
Condition/diabetes-condition-example-1
"
,

"
display
"
: 
"
Diabetes (II)
"

}
,

"
rank
"
: 
3

}

]
,

"
hospitalization
"
: 
{

"
dischargeDisposition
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
https://www.nubc.org/CodeSystem/PatDischargeStatus
"
,

"
code
"
: 
"
01
"
,

"
display
"
: 
"
Discharged to Home
"

}

]
,

"
text
"
: 
"
Discharged to Home
"

}

}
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
Location/ed-location-example-1
"
,

"
display
"
: 
"
Emergency Dept.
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
2024-02-02T03:02:00+00:00
"

}

}
,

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
discharge-encounter-example-3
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
2024-02-01T21:02:00+00:00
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

<
rank
value
=
"
1
"
 />

</
diagnosis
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
Condition/chest-pain-condition-example-1
"
 />

<
display
value
=
"
Chest Pain
"
 />

</
condition
>

<
rank
value
=
"
2
"
 />

</
diagnosis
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
Condition/diabetes-condition-example-1
"
 />

<
display
value
=
"
Diabetes (II)
"
 />

</
condition
>

<
rank
value
=
"
3
"
 />

</
diagnosis
>

<
hospitalization
>

<
dischargeDisposition
>

<
coding
>

<
system
value
=
"
https://www.nubc.org/CodeSystem/PatDischargeStatus
"
 />

<
code
value
=
"
01
"
 />

<
display
value
=
"
Discharged to Home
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
Discharged to Home
"
 />

</
dischargeDisposition
>

</
hospitalization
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
Location/ed-location-example-1
"
 />

<
display
value
=
"
Emergency Dept.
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
2024-02-02T03:02:00+00:00
"
 />

</
period
>

</
location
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

</
Encounter
>


| | |
| :--- | :--- |
| Encounter.id[0] | discharge-encounter-example-3 |
| Encounter.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0 |
| Encounter.identifier[0].use[0] | usual |
| Encounter.identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.identifier[0].value[0] | 40005104253 |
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
| Encounter.period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.period[0].end[0] | 2024-02-02T17:00:00+00:00 |
| Encounter.diagnosis[0].condition[0].reference[0] | Condition/panic-attack-condition-example-1 |
| Encounter.diagnosis[0].condition[0].display[0] | Panic Attack |
| Encounter.diagnosis[0].rank[0] | 1 |
| Encounter.diagnosis[1].condition[0].reference[0] | Condition/chest-pain-condition-example-1 |
| Encounter.diagnosis[1].condition[0].display[0] | Chest Pain |
| Encounter.diagnosis[1].rank[0] | 2 |
| Encounter.diagnosis[2].condition[0].reference[0] | Condition/diabetes-condition-example-1 |
| Encounter.diagnosis[2].condition[0].display[0] | Diabetes (II) |
| Encounter.diagnosis[2].rank[0] | 3 |
| Encounter.hospitalization[0].dischargeDisposition[0].coding[0].system[0] | https://www.nubc.org/CodeSystem/PatDischargeStatus |
| Encounter.hospitalization[0].dischargeDisposition[0].coding[0].code[0] | 01 |
| Encounter.hospitalization[0].dischargeDisposition[0].coding[0].display[0] | Discharged to Home |
| Encounter.hospitalization[0].dischargeDisposition[0].text[0] | Discharged to Home |
| Encounter.location[0].location[0].reference[0] | Location/ed-location-example-1 |
| Encounter.location[0].location[0].display[0] | Emergency Dept. |
| Encounter.location[0].physicalType[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/location-physical-type |
| Encounter.location[0].physicalType[0].coding[0].code[0] | wa |
| Encounter.location[0].physicalType[0].coding[0].display[0] | Ward |
| Encounter.location[0].period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.location[0].period[0].end[0] | 2024-02-02T03:02:00+00:00 |
| Encounter.location[1].location[0].reference[0] | Location/obs-location-example-1 |
| Encounter.location[1].location[0].display[0] | Hospital bed - OBSERVATION |
| Encounter.location[1].physicalType[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/location-physical-type |
| Encounter.location[1].physicalType[0].coding[0].code[0] | wa |
| Encounter.location[1].physicalType[0].coding[0].display[0] | Ward |
| Encounter.location[1].period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.location[1].period[0].end[0] | 2024-02-02T03:00:00+00:00 |

