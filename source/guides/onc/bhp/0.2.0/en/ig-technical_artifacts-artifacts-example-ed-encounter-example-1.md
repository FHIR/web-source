# package:fhir.onc.bhp@0.2.0 | example-ed-encounter-example-1 - FHIR R4

## Example Encounter: ed-encounter-example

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
ed-encounter-example-1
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
10005104251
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
EMER
"
,

"
display
"
: 
"
emergency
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
50849002
"
,

"
display
"
: 
"
Emergency room admission (procedure)
"

}

]
,

"
text
"
: 
"
Emergency room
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
2024-02-02T03:00:00+00:00
"

}
,

"
reasonCode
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
http://hl7.org/fhir/sid/icd-10-cm
"
,

"
code
"
: 
"
R07.9
"
,

"
display
"
: 
"
Chest pain, unspecified
"

}

]
,

"
text
"
: 
"
Angina
"

}
,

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
http://hl7.org/fhir/sid/icd-10-cm
"
,

"
code
"
: 
"
R61
"
,

"
display
"
: 
"
Generalized hyperhidrosis
"

}

]
,

"
text
"
: 
"
Sweating
"

}
,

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
http://hl7.org/fhir/sid/icd-10-cm
"
,

"
code
"
: 
"
R00.2
"
,

"
display
"
: 
"
Palpitations
"

}

]
,

"
text
"
: 
"
Palpitations
"

}

]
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
ed-encounter-example-1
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
10005104251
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
EMER
"
 />

<
display
value
=
"
emergency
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
50849002
"
 />

<
display
value
=
"
Emergency room admission (procedure)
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
Emergency room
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
2024-02-02T03:00:00+00:00
"
 />

</
period
>

<
reasonCode
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/icd-10-cm
"
 />

<
code
value
=
"
R07.9
"
 />

<
display
value
=
"
Chest pain, unspecified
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
Angina
"
 />

</
reasonCode
>

<
reasonCode
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/icd-10-cm
"
 />

<
code
value
=
"
R61
"
 />

<
display
value
=
"
Generalized hyperhidrosis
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
Sweating
"
 />

</
reasonCode
>

<
reasonCode
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/icd-10-cm
"
 />

<
code
value
=
"
R00.2
"
 />

<
display
value
=
"
Palpitations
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
Palpitations
"
 />

</
reasonCode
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
| Encounter.id[0] | ed-encounter-example-1 |
| Encounter.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0 |
| Encounter.identifier[0].use[0] | usual |
| Encounter.identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.identifier[0].value[0] | 10005104251 |
| Encounter.status[0] | finished |
| Encounter.class[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-ActCode |
| Encounter.class[0].code[0] | EMER |
| Encounter.class[0].display[0] | emergency |
| Encounter.type[0].coding[0].system[0] | http://snomed.info/sct |
| Encounter.type[0].coding[0].code[0] | 50849002 |
| Encounter.type[0].coding[0].display[0] | Emergency room admission (procedure) |
| Encounter.type[0].text[0] | Emergency room |
| Encounter.subject[0].reference[0] | Patient/bh-patient-example |
| Encounter.subject[0].display[0] | James Wolff |
| Encounter.period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.period[0].end[0] | 2024-02-02T03:00:00+00:00 |
| Encounter.reasonCode[0].coding[0].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Encounter.reasonCode[0].coding[0].code[0] | R07.9 |
| Encounter.reasonCode[0].coding[0].display[0] | Chest pain, unspecified |
| Encounter.reasonCode[0].text[0] | Angina |
| Encounter.reasonCode[1].coding[0].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Encounter.reasonCode[1].coding[0].code[0] | R61 |
| Encounter.reasonCode[1].coding[0].display[0] | Generalized hyperhidrosis |
| Encounter.reasonCode[1].text[0] | Sweating |
| Encounter.reasonCode[2].coding[0].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Encounter.reasonCode[2].coding[0].code[0] | R00.2 |
| Encounter.reasonCode[2].coding[0].display[0] | Palpitations |
| Encounter.reasonCode[2].text[0] | Palpitations |
| Encounter.diagnosis[0].condition[0].reference[0] | Condition/panic-attack-condition-example-1 |
| Encounter.diagnosis[0].condition[0].display[0] | Panic Attack |
| Encounter.diagnosis[0].rank[0] | 1 |
| Encounter.diagnosis[1].condition[0].reference[0] | Condition/chest-pain-condition-example-1 |
| Encounter.diagnosis[1].condition[0].display[0] | Chest Pain |
| Encounter.diagnosis[1].rank[0] | 2 |
| Encounter.diagnosis[2].condition[0].reference[0] | Condition/diabetes-condition-example-1 |
| Encounter.diagnosis[2].condition[0].display[0] | Diabetes (II) |
| Encounter.diagnosis[2].rank[0] | 3 |
| Encounter.location[0].location[0].reference[0] | Location/ed-location-example-1 |
| Encounter.location[0].location[0].display[0] | Emergency Dept. |
| Encounter.location[0].physicalType[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/location-physical-type |
| Encounter.location[0].physicalType[0].coding[0].code[0] | wa |
| Encounter.location[0].physicalType[0].coding[0].display[0] | Ward |
| Encounter.location[0].period[0].start[0] | 2024-02-01T21:02:00+00:00 |
| Encounter.location[0].period[0].end[0] | 2024-02-02T03:02:00+00:00 |
| Encounter.partOf[0].reference[0] | Encounter/discharge-encounter-example-3 |
| Encounter.partOf[0].identifier[0].use[0] | usual |
| Encounter.partOf[0].identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.698.8 |
| Encounter.partOf[0].identifier[0].value[0] | 40005104253 |

