# package:fhir.onc.bhp@0.2.0 | example-benzo-medication-example-1 - FHIR R4

## Example Medication: benzo-medication-example

{

"
resourceType
"
: 
"
Medication
"
,

"
id
"
: 
"
benzo-medication-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication|6.1.0
"

]

}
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
http://www.nlm.nih.gov/research/umls/rxnorm
"
,

"
code
"
: 
"
206821
"
,

"
display
"
: 
"
lorazepam 0.5 MG Oral Tablet [Ativan]
"

}

]
,

"
text
"
: 
"
lorazepam 0.5 MG Oral Tablet [Ativan]
"

}

}

<
Medication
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
benzo-medication-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication|6.1.0
"
 />

</
meta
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
http://www.nlm.nih.gov/research/umls/rxnorm
"
 />

<
code
value
=
"
206821
"
 />

<
display
value
=
"
lorazepam 0.5 MG Oral Tablet [Ativan]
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
lorazepam 0.5 MG Oral Tablet [Ativan]
"
 />

</
code
>

</
Medication
>


| | |
| :--- | :--- |
| Medication.id[0] | benzo-medication-example-1 |
| Medication.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication|6.1.0 |
| Medication.code[0].coding[0].system[0] | http://www.nlm.nih.gov/research/umls/rxnorm |
| Medication.code[0].coding[0].code[0] | 206821 |
| Medication.code[0].coding[0].display[0] | lorazepam 0.5 MG Oral Tablet [Ativan] |
| Medication.code[0].text[0] | lorazepam 0.5 MG Oral Tablet [Ativan] |

