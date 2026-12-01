# package:fhir.onc.bhp@0.2.0 | example-mental-health-hx-physical-example-1 - FHIR R4

## Example DocumentReference: mental-health-hx-physical-example

{

"
[resourceType](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
DocumentReference
"
,

"
[id](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.id)
"
: 
"
mental-health-hx-physical-example-1
"
,

"
[meta](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.meta)
"
: 
{

"
[profile](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
[

"
http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes
"

]

}
,

"
[status](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.status)
"
: 
"
current
"
,

"
[type](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.type)
"
: 
{

"
[coding](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
[

{

"
[system](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
http://loinc.org
"
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
78306-8
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Mental Health History and Physical Note
"

}

]
,

"
[text](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Mental Health History and Physical Note
"

}
,

"
[category](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.category)
"
: 
[

{

"
[coding](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
[

{

"
[system](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-documentreference-category
"
,

"
[code](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
clinical-note
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Clinical Note
"

}

]
,

"
[text](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Clinical Note
"

}

]
,

"
[subject](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.subject)
"
: 
{

"
[reference](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
James Wolff
"

}
,

"
[date](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.date)
"
: 
"
2024-01-01T15:29:46+00:00
"
,

"
[author](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.author)
"
: 
[

{

"
[reference](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Practitioner/mental-health-provider-example-1
"
,

"
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
"
: 
"
Dr. Lazslo Cravensworth
"

}

]
,

"
[content](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content)
"
: 
[

{

"
[attachment](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment)
"
: 
{

"
[contentType](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment.contentType)
"
: 
"
text/plain
"
,

"
[data](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment.data)
"
: 
"
Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4=
"

}

}

]

}

<
[DocumentReference](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.id)
value
=
"
mental-health-hx-physical-example-1
"
 />

<
[meta](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.meta)
>

<
[profile](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes
"
 />

</
meta
>

<
[status](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.status)
value
=
"
current
"
 />

<
[type](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.type)
>

<
[coding](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
>

<
[system](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
http://loinc.org
"
 />

<
[code](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
78306-8
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Mental Health History and Physical Note
"
 />

</
coding
>

<
[text](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Mental Health History and Physical Note
"
 />

</
type
>

<
[category](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.category)
>

<
[coding](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
>

<
[system](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-documentreference-category
"
 />

<
[code](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
clinical-note
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Clinical Note
"
 />

</
coding
>

<
[text](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Clinical Note
"
 />

</
category
>

<
[subject](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.subject)
>

<
[reference](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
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
[date](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.date)
value
=
"
2024-01-01T15:29:46+00:00
"
 />

<
[author](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.author)
>

<
[reference](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Practitioner/mental-health-provider-example-1
"
 />

<
[display](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md)
value
=
"
Dr. Lazslo Cravensworth
"
 />

</
author
>

<
[content](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content)
>

<
[attachment](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment)
>

<
[contentType](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment.contentType)
value
=
"
text/plain
"
 />

<
[data](ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.md#DocumentReference.content.attachment.data)
value
=
"
Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4=
"
 />

</
attachment
>

</
content
>

</
DocumentReference
>


| | |
| :--- | :--- |
| DocumentReference.id[0] | mental-health-hx-physical-example-1 |
| DocumentReference.meta[0].profile[0] | http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes |
| DocumentReference.status[0] | current |
| DocumentReference.type[0].coding[0].system[0] | http://loinc.org |
| DocumentReference.type[0].coding[0].code[0] | 78306-8 |
| DocumentReference.type[0].coding[0].display[0] | Mental Health History and Physical Note |
| DocumentReference.type[0].text[0] | Mental Health History and Physical Note |
| DocumentReference.category[0].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-documentreference-category |
| DocumentReference.category[0].coding[0].code[0] | clinical-note |
| DocumentReference.category[0].coding[0].display[0] | Clinical Note |
| DocumentReference.category[0].text[0] | Clinical Note |
| DocumentReference.subject[0].reference[0] | Patient/bh-patient-example |
| DocumentReference.subject[0].display[0] | James Wolff |
| DocumentReference.date[0] | 2024-01-01T15:29:46+00:00 |
| DocumentReference.author[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| DocumentReference.author[0].display[0] | Dr. Lazslo Cravensworth |
| DocumentReference.content[0].attachment[0].contentType[0] | text/plain |
| DocumentReference.content[0].attachment[0].data[0] | Tm8gYWN0aXZpdHkgcmVzdHJpY3Rpb24sIHJlZ3VsYXIgZGlldCwgZm9sbG93IHVwIGluIHR3byB0byB0aHJlZSB3ZWVrcyB3aXRoIHByaW1hcnkgY2FyZSBwcm92aWRlci4= |

