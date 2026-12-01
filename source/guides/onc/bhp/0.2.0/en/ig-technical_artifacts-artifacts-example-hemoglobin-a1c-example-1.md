# package:fhir.onc.bhp@0.2.0 | example-hemoglobin-a1c-example-1 - FHIR R4

## Example Observation: hemoglobin-a1c-example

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
hemoglobin-a1c-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-lab|6.1.0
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
laboratory
"
,

"
display
"
: 
"
Laboratory
"

}

]
,

"
text
"
: 
"
Laboratory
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
4548-4
"
,

"
display
"
: 
"
Hemoglobin A1c/Hemoglobin.total in Blood
"

}

]
,

"
text
"
: 
"
Hemoglobin A1c/Hemoglobin.total in Blood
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
2024-02-05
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
Practitioner/pcp-provider-example-1
"
,

"
display
"
: 
"
Dr. Doc Family
"

}

]
,

"
valueQuantity
"
: 
{

"
value
"
: 
6.9
,

"
unit
"
: 
"
%
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"
,

"
code
"
: 
"
%
"

}
,

"
interpretation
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
http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation
"
,

"
code
"
: 
"
H
"
,

"
display
"
: 
"
High
"

}

]
,

"
text
"
: 
"
High
"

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
hemoglobin-a1c-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-lab|6.1.0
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
laboratory
"
 />

<
display
value
=
"
Laboratory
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
Laboratory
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
4548-4
"
 />

<
display
value
=
"
Hemoglobin A1c/Hemoglobin.total in Blood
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
Hemoglobin A1c/Hemoglobin.total in Blood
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
2024-02-05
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
Practitioner/pcp-provider-example-1
"
 />

<
display
value
=
"
Dr. Doc Family
"
 />

</
performer
>

<
valueQuantity
>

<
value
value
=
"
6.9
"
 />

<
unit
value
=
"
%
"
 />

<
system
value
=
"
http://unitsofmeasure.org
"
 />

<
code
value
=
"
%
"
 />

</
valueQuantity
>

<
interpretation
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation
"
 />

<
code
value
=
"
H
"
 />

<
display
value
=
"
High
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
High
"
 />

</
interpretation
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | hemoglobin-a1c-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-lab|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | laboratory |
| Observation.category[0].coding[0].display[0] | Laboratory |
| Observation.category[0].text[0] | Laboratory |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 4548-4 |
| Observation.code[0].coding[0].display[0] | Hemoglobin A1c/Hemoglobin.total in Blood |
| Observation.code[0].text[0] | Hemoglobin A1c/Hemoglobin.total in Blood |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-05 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0].value[0] | 6.9 |
| Observation.value[0].unit[0] | % |
| Observation.value[0].system[0] | http://unitsofmeasure.org |
| Observation.value[0].code[0] | % |
| Observation.interpretation[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation |
| Observation.interpretation[0].coding[0].code[0] | H |
| Observation.interpretation[0].coding[0].display[0] | High |
| Observation.interpretation[0].text[0] | High |

