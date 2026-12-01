# Resource housing-insecurity-example-1 (Goal)



## Resource Content

```json
{
  "resourceType" : "Goal",
  "id" : "housing-insecurity-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Goal"]
  },
  "lifecycleStatus" : "active",
  "achievementStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/goal-achievement",
      "code" : "improving",
      "display" : "Improving"
    }]
  },
  "category" : [{
    "coding" : [{
      "system" : "http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes",
      "code" : "housing-instability",
      "display" : "Housing Instability"
    }]
  }],
  "description" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "611211000124100",
      "display" : "Housing security (finding)"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "target" : [{
    "measure" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "93033-9",
        "display" : "Are you worried about losing your housing [PRAPARE]"
      }]
    },
    "detailCodeableConcept" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "LA33-6",
        "display" : "Yes"
      }]
    },
    "dueDate" : "2024-12-10"
  }],
  "statusDate" : "2024-02-01"
}

```
