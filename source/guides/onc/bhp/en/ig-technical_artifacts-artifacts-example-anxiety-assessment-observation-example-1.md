# package:fhir.onc.bhp@0.2.0 | example-anxiety-assessment-observation-example-1 - FHIR R4

## Example Observation: anxiety-assessment-observation-example

{

"
resourceType
"
: 
"
Observation
"
,

"
id
"
: 
"
anxiety-assessment-observation-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0
"

]

}
,

"
status
"
: 
"
final
"
,

"
category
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
http://terminology.hl7.org/CodeSystem/observation-category
"
,

"
code
"
: 
"
survey
"
,

"
display
"
: 
"
Survey
"

}

]
,

"
text
"
: 
"
Survey
"

}

]
,

"
code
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
http://loinc.org
"
,

"
code
"
: 
"
71891-6
"
,

"
display
"
: 
"
M3 Checklist - follow-up [M3]
"

}

]
,

"
text
"
: 
"
M3 Checklist
"

}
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
effectiveDateTime
"
: 
"
2024-02-01
"
,

"
performer
"
: 
[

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

]
,

"
component
"
: 
[

{

"
code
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
http://loinc.org
"
,

"
code
"
: 
"
71816-3
"
,

"
display
"
: 
"
I have attacks of anxiety or panic since I took my last screen [M3]
"

}

]
,

"
text
"
: 
"
I have attacks of anxiety or panic since I took my last screen [M3]
"

}
,

"
valueCodeableConcept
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
http://loinc.org
"
,

"
code
"
: 
"
LA14734-0
"
,

"
display
"
: 
"
Most of the time
"

}

]
,

"
text
"
: 
"
Most of the time
"

}

}

]

}

<
Observation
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
anxiety-assessment-observation-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0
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
final
"
 />

<
category
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/observation-category
"
 />

<
code
value
=
"
survey
"
 />

<
display
value
=
"
Survey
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
Survey
"
 />

</
category
>

<
code
>

<
coding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
71891-6
"
 />

<
display
value
=
"
M3 Checklist - follow-up [M3]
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
M3 Checklist
"
 />

</
code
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
effectiveDateTime
value
=
"
2024-02-01
"
 />

<
performer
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
performer
>

<
component
>

<
code
>

<
coding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
71816-3
"
 />

<
display
value
=
"
I have attacks of anxiety or panic since I took my last screen [M3]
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
I have attacks of anxiety or panic since I took my last screen [M3]
"
 />

</
code
>

<
valueCodeableConcept
>

<
coding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA14734-0
"
 />

<
display
value
=
"
Most of the time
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
Most of the time
"
 />

</
valueCodeableConcept
>

</
component
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | anxiety-assessment-observation-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | survey |
| Observation.category[0].coding[0].display[0] | Survey |
| Observation.category[0].text[0] | Survey |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 71891-6 |
| Observation.code[0].coding[0].display[0] | M3 Checklist - follow-up [M3] |
| Observation.code[0].text[0] | M3 Checklist |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Lazslo Cravensworth |
| Observation.component[0].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[0].code[0].coding[0].code[0] | 71816-3 |
| Observation.component[0].code[0].coding[0].display[0] | I have attacks of anxiety or panic since I took my last screen [M3] |
| Observation.component[0].code[0].text[0] | I have attacks of anxiety or panic since I took my last screen [M3] |
| Observation.component[0].value[0].coding[0].system[0] | http://loinc.org |
| Observation.component[0].value[0].coding[0].code[0] | LA14734-0 |
| Observation.component[0].value[0].coding[0].display[0] | Most of the time |
| Observation.component[0].value[0].text[0] | Most of the time |

