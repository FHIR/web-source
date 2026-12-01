# package:fhir.onc.bhp@0.2.0 | example-barthel-index-functional-status-example-1 - FHIR R4

## Example QuestionnaireResponse: barthel-index-functional-status-example

{

"
resourceType
"
: 
"
QuestionnaireResponse
"
,

"
id
"
: 
"
barthel-index-functional-status-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0
"

]

}
,

"
questionnaire
"
: 
"
https://www.sralab.org/sites/default/files/2017-07/barthel.pdf
"
,

"
status
"
: 
"
completed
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
authored
"
: 
"
2024-02-01T20:50:32.718Z
"
,

"
author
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

}
,

"
item
"
: 
[

{

"
linkId
"
: 
"
/83184-2
"
,

"
text
"
: 
"
Feeding or eating ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA12302-8
"
,

"
display
"
: 
"
Independent
"

}

}

]

}
,

{

"
linkId
"
: 
"
/83185-9
"
,

"
text
"
: 
"
Transferring ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA12302-8
"
,

"
display
"
: 
"
Independent
"

}

}

]

}
,

{

"
linkId
"
: 
"
/96767-9
"
,

"
text
"
: 
"
Grooming ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31644-0
"
,

"
display
"
: 
"
Independent face/hair/teeth/shaving (implements provided)
"

}

}

]

}
,

{

"
linkId
"
: 
"
/83183-4
"
,

"
text
"
: 
"
Toileting ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31632-5
"
,

"
display
"
: 
"
Independent (on and off, dressing, wiping)
"

}

}

]

}
,

{

"
linkId
"
: 
"
/83181-8
"
,

"
text
"
: 
"
Bathing ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31636-6
"
,

"
display
"
: 
"
Independent (or in shower)
"

}

}

]

}
,

{

"
linkId
"
: 
"
/83186-7
"
,

"
text
"
: 
"
Ambulation ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31642-4
"
,

"
display
"
: 
"
Independent (but may use any aid; for example, stick) >50 yards
"

}

}

]

}
,

{

"
linkId
"
: 
"
/96758-8
"
,

"
text
"
: 
"
Stairs ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA12302-8
"
,

"
display
"
: 
"
Independent
"

}

}

]

}
,

{

"
linkId
"
: 
"
/83182-6
"
,

"
text
"
: 
"
Dressing ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31638-2
"
,

"
display
"
: 
"
Independent (including buttons, zips, laces, etc.)
"

}

}

]

}
,

{

"
linkId
"
: 
"
/96759-6
"
,

"
text
"
: 
"
Bowel control ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31625-9
"
,

"
display
"
: 
"
Continent
"

}

}

]

}
,

{

"
linkId
"
: 
"
/96760-4
"
,

"
text
"
: 
"
Bladder control ability
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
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
LA31625-9
"
,

"
display
"
: 
"
Continent
"

}

}

]

}
,

{

"
linkId
"
: 
"
/96761-2
"
,

"
text
"
: 
"
Total score Barthel Index
"
,

"
answer
"
: 
[

{

"
valueInteger
"
: 
100

}

]

}

]

}

<
QuestionnaireResponse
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
barthel-index-functional-status-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0
"
 />

</
meta
>

<
questionnaire
value
=
"
https://www.sralab.org/sites/default/files/2017-07/barthel.pdf
"
 />

<
status
value
=
"
completed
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
authored
value
=
"
2024-02-01T20:50:32.718Z
"
 />

<
author
>

<
reference
value
=
"
Practitioner/ed-physician-example-1
"
 />

</
author
>

<
item
>

<
linkId
value
=
"
/83184-2
"
 />

<
text
value
=
"
Feeding or eating ability
"
 />

<
answer
>

<
valueCoding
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
LA12302-8
"
 />

<
display
value
=
"
Independent
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/83185-9
"
 />

<
text
value
=
"
Transferring ability
"
 />

<
answer
>

<
valueCoding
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
LA12302-8
"
 />

<
display
value
=
"
Independent
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/96767-9
"
 />

<
text
value
=
"
Grooming ability
"
 />

<
answer
>

<
valueCoding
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
LA31644-0
"
 />

<
display
value
=
"
Independent face/hair/teeth/shaving (implements provided)
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/83183-4
"
 />

<
text
value
=
"
Toileting ability
"
 />

<
answer
>

<
valueCoding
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
LA31632-5
"
 />

<
display
value
=
"
Independent (on and off, dressing, wiping)
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/83181-8
"
 />

<
text
value
=
"
Bathing ability
"
 />

<
answer
>

<
valueCoding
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
LA31636-6
"
 />

<
display
value
=
"
Independent (or in shower)
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/83186-7
"
 />

<
text
value
=
"
Ambulation ability
"
 />

<
answer
>

<
valueCoding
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
LA31642-4
"
 />

<
display
value
=
"
Independent (but may use any aid; for example, stick) >50 yards
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/96758-8
"
 />

<
text
value
=
"
Stairs ability
"
 />

<
answer
>

<
valueCoding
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
LA12302-8
"
 />

<
display
value
=
"
Independent
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/83182-6
"
 />

<
text
value
=
"
Dressing ability
"
 />

<
answer
>

<
valueCoding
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
LA31638-2
"
 />

<
display
value
=
"
Independent (including buttons, zips, laces, etc.)
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/96759-6
"
 />

<
text
value
=
"
Bowel control ability
"
 />

<
answer
>

<
valueCoding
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
LA31625-9
"
 />

<
display
value
=
"
Continent
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/96760-4
"
 />

<
text
value
=
"
Bladder control ability
"
 />

<
answer
>

<
valueCoding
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
LA31625-9
"
 />

<
display
value
=
"
Continent
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/96761-2
"
 />

<
text
value
=
"
Total score Barthel Index
"
 />

<
answer
>

<
valueInteger
value
=
"
100
"
 />

</
answer
>

</
item
>

</
QuestionnaireResponse
>


| | |
| :--- | :--- |
| QuestionnaireResponse.id[0] | barthel-index-functional-status-example-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | https://www.sralab.org/sites/default/files/2017-07/barthel.pdf |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /83184-2 |
| QuestionnaireResponse.item[0].text[0] | Feeding or eating ability |
| QuestionnaireResponse.item[0].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[0].answer[0].value[0].code[0] | LA12302-8 |
| QuestionnaireResponse.item[0].answer[0].value[0].display[0] | Independent |
| QuestionnaireResponse.item[1].linkId[0] | /83185-9 |
| QuestionnaireResponse.item[1].text[0] | Transferring ability |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA12302-8 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | Independent |
| QuestionnaireResponse.item[2].linkId[0] | /96767-9 |
| QuestionnaireResponse.item[2].text[0] | Grooming ability |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA31644-0 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | Independent face/hair/teeth/shaving (implements provided) |
| QuestionnaireResponse.item[3].linkId[0] | /83183-4 |
| QuestionnaireResponse.item[3].text[0] | Toileting ability |
| QuestionnaireResponse.item[3].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[3].answer[0].value[0].code[0] | LA31632-5 |
| QuestionnaireResponse.item[3].answer[0].value[0].display[0] | Independent (on and off, dressing, wiping) |
| QuestionnaireResponse.item[4].linkId[0] | /83181-8 |
| QuestionnaireResponse.item[4].text[0] | Bathing ability |
| QuestionnaireResponse.item[4].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[4].answer[0].value[0].code[0] | LA31636-6 |
| QuestionnaireResponse.item[4].answer[0].value[0].display[0] | Independent (or in shower) |
| QuestionnaireResponse.item[5].linkId[0] | /83186-7 |
| QuestionnaireResponse.item[5].text[0] | Ambulation ability |
| QuestionnaireResponse.item[5].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[5].answer[0].value[0].code[0] | LA31642-4 |
| QuestionnaireResponse.item[5].answer[0].value[0].display[0] | Independent (but may use any aid; for example, stick) >50 yards |
| QuestionnaireResponse.item[6].linkId[0] | /96758-8 |
| QuestionnaireResponse.item[6].text[0] | Stairs ability |
| QuestionnaireResponse.item[6].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[6].answer[0].value[0].code[0] | LA12302-8 |
| QuestionnaireResponse.item[6].answer[0].value[0].display[0] | Independent |
| QuestionnaireResponse.item[7].linkId[0] | /83182-6 |
| QuestionnaireResponse.item[7].text[0] | Dressing ability |
| QuestionnaireResponse.item[7].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[7].answer[0].value[0].code[0] | LA31638-2 |
| QuestionnaireResponse.item[7].answer[0].value[0].display[0] | Independent (including buttons, zips, laces, etc.) |
| QuestionnaireResponse.item[8].linkId[0] | /96759-6 |
| QuestionnaireResponse.item[8].text[0] | Bowel control ability |
| QuestionnaireResponse.item[8].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[8].answer[0].value[0].code[0] | LA31625-9 |
| QuestionnaireResponse.item[8].answer[0].value[0].display[0] | Continent |
| QuestionnaireResponse.item[9].linkId[0] | /96760-4 |
| QuestionnaireResponse.item[9].text[0] | Bladder control ability |
| QuestionnaireResponse.item[9].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[9].answer[0].value[0].code[0] | LA31625-9 |
| QuestionnaireResponse.item[9].answer[0].value[0].display[0] | Continent |
| QuestionnaireResponse.item[10].linkId[0] | /96761-2 |
| QuestionnaireResponse.item[10].text[0] | Total score Barthel Index |
| QuestionnaireResponse.item[10].answer[0].value[0] | 100 |

