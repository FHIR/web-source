# package:fhir.onc.bhp@0.2.0 | example-bh-grant-info-observation-example-1 - FHIR R4

## Example Observation: bh-grant-info-observation-example

{

"
[resourceType](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Observation
"
,

"
[id](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.id)
"
: 
"
bh-grant-info-observation-example-1
"
,

"
[meta](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.meta)
"
: 
{

"
[profile](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
[

"
http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info
"

]

}
,

"
[extension](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.extension)
"
: 
[

{

"
[extension](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
[

{

"
[url](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
program-id
"
,

"
[valueString](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
SP-23-004
"

}
,

{

"
[url](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
grant-number
"
,

"
[valueString](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
SP083783-01
"

}

]
,

"
[url](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"

}

]
,

"
[status](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.status)
"
: 
"
final
"
,

"
[category](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.category)
"
: 
[

{

"
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
[

{

"
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
funding-program-info
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Program Funding Information
"

}

]
,

"
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Program Funding Information
"

}

]
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.code)
"
: 
{

"
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
[

{

"
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
grant-funding-type
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Grant Funding Type
"

}

]
,

"
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Behavioral Health Grant Funding Type
"

}
,

"
[subject](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.subject)
"
: 
{

"
[reference](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
James Wolff
"

}
,

"
[effectiveDateTime](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.effectiveDateTime)
"
: 
"
2024-02-01
"
,

"
[performer](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.performer)
"
: 
[

{

"
[reference](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Organization/mh-provider-example-1
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Florida Mental Health Provider Associates
"

}

]
,

"
[valueCodeableConcept](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.valueCodeableConcept)
"
: 
{

"
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
[

{

"
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
discretionary
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Discretionary Funding
"

}

]
,

"
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
"
: 
"
Discretionary Grant Funding
"

}

}

<
[Observation](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.id)
value
=
"
bh-grant-info-observation-example-1
"
 />

<
[meta](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.meta)
>

<
[profile](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info
"
 />

</
meta
>

<
[extension](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.extension)
url
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"
>

<
[extension](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
url
=
"
program-id
"
>

<
[valueString](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
SP-23-004
"
 />

</
extension
>

<
[extension](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
url
=
"
grant-number
"
>

<
[valueString](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
SP083783-01
"
 />

</
extension
>

</
extension
>

<
[status](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.status)
value
=
"
final
"
 />

<
[category](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.category)
>

<
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
>

<
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
 />

<
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
funding-program-info
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Program Funding Information
"
 />

</
coding
>

<
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Program Funding Information
"
 />

</
category
>

<
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.code)
>

<
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
>

<
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
 />

<
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
grant-funding-type
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Grant Funding Type
"
 />

</
coding
>

<
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Behavioral Health Grant Funding Type
"
 />

</
code
>

<
[subject](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.subject)
>

<
[reference](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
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
[effectiveDateTime](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
2024-02-01
"
 />

<
[performer](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md#Observation.performer)
>

<
[reference](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Organization/mh-provider-example-1
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Florida Mental Health Provider Associates
"
 />

</
performer
>

<
[valueCodeableConcept](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
>

<
[coding](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
>

<
[system](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes
"
 />

<
[code](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
discretionary
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Discretionary Funding
"
 />

</
coding
>

<
[text](ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.md)
value
=
"
Discretionary Grant Funding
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
| Observation.id[0] | bh-grant-info-observation-example-1 |
| Observation.meta[0].profile[0] | http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info |
| Observation.extension[0].extension[0].url[0] | program-id |
| Observation.extension[0].extension[0].value[0] | SP-23-004 |
| Observation.extension[0].extension[1].url[0] | grant-number |
| Observation.extension[0].extension[1].value[0] | SP083783-01 |
| Observation.extension[0].url[0] | http://fhir.org/guides/onc/bhp/StructureDefinition/program-info |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes |
| Observation.category[0].coding[0].code[0] | funding-program-info |
| Observation.category[0].coding[0].display[0] | Program Funding Information |
| Observation.category[0].text[0] | Program Funding Information |
| Observation.code[0].coding[0].system[0] | http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes |
| Observation.code[0].coding[0].code[0] | grant-funding-type |
| Observation.code[0].coding[0].display[0] | Grant Funding Type |
| Observation.code[0].text[0] | Behavioral Health Grant Funding Type |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Organization/mh-provider-example-1 |
| Observation.performer[0].display[0] | Florida Mental Health Provider Associates |
| Observation.value[0].coding[0].system[0] | http://fhir.org/guides/onc/bhp/CodeSystem/bh-funding-type-codes |
| Observation.value[0].coding[0].code[0] | discretionary |
| Observation.value[0].coding[0].display[0] | Discretionary Funding |
| Observation.value[0].text[0] | Discretionary Grant Funding |

