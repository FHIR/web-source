# package:fhir.onc.bhp@0.2.0 | example-disability-status-observation-example-1 - FHIR R4

## Example Observation: disability-status-observation-example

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
disability-status-observation-example-1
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
89571-4
"
,

"
display
"
: 
"
Disability status [CUBS]
"

}

]
,

"
text
"
: 
"
Disability status [CUBS]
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
LA29243-5
"
,

"
display
"
: 
"
I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc.
"

}

]
,

"
text
"
: 
"
I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc.
"

}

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
disability-status-observation-example-1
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
89571-4
"
 />

<
display
value
=
"
Disability status [CUBS]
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
Disability status [CUBS]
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
LA29243-5
"
 />

<
display
value
=
"
I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc.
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
I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc.
"
 />

</
valueCodeableConcept
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | disability-status-observation-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | survey |
| Observation.category[0].coding[0].display[0] | Survey |
| Observation.category[0].text[0] | Survey |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 89571-4 |
| Observation.code[0].coding[0].display[0] | Disability status [CUBS] |
| Observation.code[0].text[0] | Disability status [CUBS] |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Lazslo Cravensworth |
| Observation.value[0].coding[0].system[0] | http://loinc.org |
| Observation.value[0].coding[0].code[0] | LA29243-5 |
| Observation.value[0].coding[0].display[0] | I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc. |
| Observation.value[0].text[0] | I'm Vulnerable - I sometimes or periodically have acute or chronic symptoms affecting housing, employment, social interactions, etc. |

