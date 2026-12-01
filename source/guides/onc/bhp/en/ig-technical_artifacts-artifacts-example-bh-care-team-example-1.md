# package:fhir.onc.bhp@0.2.0 | example-bh-care-team-example-1 - FHIR R4

## Example CareTeam: bh-care-team-example

{

"
resourceType
"
: 
"
CareTeam
"
,

"
id
"
: 
"
bh-care-team-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-careteam|6.1.0
"

]

}
,

"
status
"
: 
"
active
"
,

"
name
"
: 
"
Example CareTeam
"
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
participant
"
: 
[

{

"
role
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
309339007
"
,

"
display
"
: 
"
Adult intensive care specialist (occupation)
"

}

]

}

]
,

"
member
"
: 
{

"
reference
"
: 
"
Practitioner/ed-physician-example-1
"
,

"
display
"
: 
"
Wise Owl, MD
"

}

}
,

{

"
role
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
310190000
"
,

"
display
"
: 
"
Mental health counselor (occupation)
"

}

]

}

]
,

"
member
"
: 
{

"
reference
"
: 
"
Practitioner/mental-health-provider-example-1
"
,

"
display
"
: 
"
Dr. Lazslo Cravensworth
"

}

}

]

}

<
CareTeam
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
bh-care-team-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-careteam|6.1.0
"
 />

</
meta
>

<
status
value
=
"
active
"
 />

<
name
value
=
"
Example CareTeam
"
 />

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
participant
>

<
role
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
309339007
"
 />

<
display
value
=
"
Adult intensive care specialist (occupation)
"
 />

</
coding
>

</
role
>

<
member
>

<
reference
value
=
"
Practitioner/ed-physician-example-1
"
 />

<
display
value
=
"
Wise Owl, MD
"
 />

</
member
>

</
participant
>

<
participant
>

<
role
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
310190000
"
 />

<
display
value
=
"
Mental health counselor (occupation)
"
 />

</
coding
>

</
role
>

<
member
>

<
reference
value
=
"
Practitioner/mental-health-provider-example-1
"
 />

<
display
value
=
"
Dr. Lazslo Cravensworth
"
 />

</
member
>

</
participant
>

</
CareTeam
>


| | |
| :--- | :--- |
| CareTeam.id[0] | bh-care-team-example-1 |
| CareTeam.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-careteam|6.1.0 |
| CareTeam.status[0] | active |
| CareTeam.name[0] | Example CareTeam |
| CareTeam.subject[0].reference[0] | Patient/bh-patient-example |
| CareTeam.subject[0].display[0] | James Wolff |
| CareTeam.participant[0].role[0].coding[0].system[0] | http://snomed.info/sct |
| CareTeam.participant[0].role[0].coding[0].code[0] | 309339007 |
| CareTeam.participant[0].role[0].coding[0].display[0] | Adult intensive care specialist (occupation) |
| CareTeam.participant[0].member[0].reference[0] | Practitioner/ed-physician-example-1 |
| CareTeam.participant[0].member[0].display[0] | Wise Owl, MD |
| CareTeam.participant[1].role[0].coding[0].system[0] | http://snomed.info/sct |
| CareTeam.participant[1].role[0].coding[0].code[0] | 310190000 |
| CareTeam.participant[1].role[0].coding[0].display[0] | Mental health counselor (occupation) |
| CareTeam.participant[1].member[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| CareTeam.participant[1].member[0].display[0] | Dr. Lazslo Cravensworth |

