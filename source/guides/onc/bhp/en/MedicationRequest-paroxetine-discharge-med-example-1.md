# Resource paroxetine-discharge-med-example-1 (MedicationRequest)



## Resource Content

```json
{
  "resourceType" : "MedicationRequest",
  "id" : "paroxetine-discharge-med-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0"]
  },
  "extension" : [{
    "extension" : [{
      "url" : "medicationAdherence",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "129834002",
          "display" : "Noncompliance with medication regimen (finding)"
        }],
        "text" : "Noncompliance with medication regimen (finding)"
      }
    },
    {
      "url" : "dateAsserted",
      "valueDateTime" : "2024-02-01T08:15:49.449Z"
    },
    {
      "url" : "informationSource",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "116154003",
          "display" : "Patient (person)"
        }]
      }
    },
    {
      "url" : "informationSource",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "https://www.cdc.gov/nhsn/cdaportal/terminology/codesystem/hsloc.html",
          "code" : "1179-1",
          "display" : "Pharmacy"
        }]
      }
    }],
    "url" : "http://hl7.org/fhir/us/core/StructureDefinition/us-core-medication-adherence"
  }],
  "status" : "completed",
  "intent" : "order",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/medicationrequest-category",
      "code" : "discharge",
      "display" : "Discharge"
    }]
  }],
  "medicationCodeableConcept" : {
    "coding" : [{
      "system" : "http://www.nlm.nih.gov/research/umls/rxnorm",
      "code" : "1738483",
      "display" : "paroxetine hydrochloride 10 MG Oral Tablet"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "encounter" : {
    "reference" : "Encounter/ed-encounter-example-1",
    "display" : "Emergency Department"
  },
  "requester" : {
    "reference" : "Practitioner/mental-health-provider-example-1",
    "display" : "Dr. Lazslo Cravensworth"
  },
  "reasonReference" : [{
    "reference" : "Condition/depression-condition-example-1"
  }],
  "dosageInstruction" : [{
    "text" : "Take 1 tablet daily"
  }],
  "dispenseRequest" : {
    "numberOfRepeatsAllowed" : 3,
    "quantity" : {
      "value" : 30,
      "unit" : "mg",
      "system" : "http://unitsofmeasure.org",
      "code" : "mg"
    }
  }
}

```
